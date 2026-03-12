<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Equity;
use App\Models\User;
use App\Http\Resources\OrderCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Order::with(['equity', 'user', 'broker', 'subBroker', 'trades']);

        // Filter based on user type
        switch ($user->user_type) {
            case 'broker':
                // Get sub-brokers under this broker
                $subBrokerIds = User::where('user_type', 'sub_broker')
                    ->where('parent_id', $user->id)
                    ->pluck('id');
                
                // Get customers under these sub-brokers
                $customerIds = User::where('user_type', 'customer')
                    ->whereIn('parent_id', $subBrokerIds)
                    ->pluck('id');
                
                $query->whereIn('user_id', $customerIds);
                break;
                
            case 'sub_broker':
                // Get customers under this sub-broker
                $customerIds = User::where('user_type', 'customer')
                    ->where('parent_id', $user->id)
                    ->pluck('id');
                
                $query->whereIn('user_id', $customerIds);
                break;
                
            case 'customer':
                $query->where('user_id', $user->id);
                break;
                
            case 'admin':
                // Admin sees all orders
                break;
        }

        $orders = $query->latest()->paginate(15);
        
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $user = auth()->user();
        
        // Get equities for dropdown
        $equities = Equity::all();
        
        // Get user-specific data
        $balance = 0;
        $brokerId = null;
        $subBrokerId = null;
        
        if ($user->user_type === 'customer') {
            // Get customer's available balance (you may need to implement this)
            $balance = 10000; // Placeholder value
            
            // Get broker and sub-broker IDs if applicable
            if ($user->parent_id) {
                $parent = User::find($user->parent_id);
                if ($parent && $parent->user_type === 'sub_broker') {
                    $subBrokerId = $parent->id;
                    $brokerId = $parent->parent_id;
                }
            }
        }
        
        return view('orders.create', compact('equities', 'balance', 'brokerId', 'subBrokerId'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        $validator = Validator::make($request->all(), [
            'equity_id' => 'required|exists:equities,id',
            'order_type' => 'required|in:BUY,SELL',
            'transaction_type' => 'required|in:REGULAR,MARGIN,INTRADAY',
            'quantity' => 'required|numeric|min:1',
            'price' => 'required_if:price_type,LIMIT,STOP_LOSS,STOP_LOSS_LIMIT|nullable|numeric|min:0',
            'trigger_price' => 'required_if:price_type,STOP_LOSS,STOP_LOSS_LIMIT|nullable|numeric|min:0',
            'price_type' => 'required|in:MARKET,LIMIT,STOP_LOSS,STOP_LOSS_LIMIT',
            'validity' => 'required|in:DAY,IOC,GTC,GTD',
            'valid_until' => 'required_if:validity,GTD|nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Generate unique order number
        $orderNumber = 'ORD-' . strtoupper(Str::random(8));
        
        // Calculate total value
        $price = $request->price ?? 0;
        if ($request->price_type === 'MARKET') {
            $equity = Equity::find($request->equity_id);
            $price = $equity->current_market_price;
        }
        
        $totalValue = $request->quantity * $price;
        
        // Determine broker and sub-broker IDs
        $brokerId = null;
        $subBrokerId = null;
        
        if ($user->user_type === 'customer' && $user->parent_id) {
            $parent = User::find($user->parent_id);
            if ($parent && $parent->user_type === 'sub_broker') {
                $subBrokerId = $parent->id;
                $brokerId = $parent->parent_id;
            }
        }

        // Create order
        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'broker_id' => $brokerId,
            'sub_broker_id' => $subBrokerId,
            'equity_id' => $request->equity_id,
            'order_type' => $request->order_type,
            'transaction_type' => $request->transaction_type,
            'quantity' => $request->quantity,
            'price' => $request->price_type === 'MARKET' ? null : $request->price,
            'trigger_price' => $request->trigger_price,
            'price_type' => $request->price_type,
            'validity' => $request->validity,
            'valid_until' => $request->valid_until,
            'status' => 'PENDING',
            'filled_quantity' => 0,
            'pending_quantity' => $request->quantity,
            'total_value' => $totalValue,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Log activity
        if (method_exists($user, 'logActivity')) {
            $user->logActivity(
                'order_placed',
                'Order placed',
                "Order #{$orderNumber} placed for {$request->quantity} shares",
                ['order_id' => $order->id]
            );
        }

        return redirect()->route('orders.index')
            ->with('success', 'Order placed successfully!');
    }

    public function show($id)
    {
        $order = Order::with(['equity', 'user', 'broker', 'subBroker', 'trades'])
            ->findOrFail($id);
        
        $this->authorize('view', $order);
        
        return view('orders.show', compact('order'));
    }

    public function cancel(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $user = $request->user();
        
        // Check if user can cancel this order
        if ($order->user_id !== $user->id && $user->user_type !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Check if order can be cancelled
        if (!in_array($order->status, ['PENDING', 'PARTIALLY_FILLED'])) {
            return response()->json(['error' => 'Order cannot be cancelled'], 400);
        }

        $order->update([
            'status' => 'CANCELLED',
            'cancelled_at' => now(),
            'cancellation_reason' => $request->reason ?? 'User requested cancellation'
        ]);

        // Log activity
        if (method_exists($user, 'logActivity')) {
            $user->logActivity(
                'order_cancelled',
                'Order cancelled',
                "Order #{$order->order_number} cancelled",
                ['order_id' => $order->id]
            );
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('orders.index')
            ->with('success', 'Order cancelled successfully!');
    }
}