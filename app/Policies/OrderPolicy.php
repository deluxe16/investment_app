<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function view(User $user, Order $order)
    {
        return $user->id === $order->user_id ||
               ($user->isBroker() && $user->broker->id === $order->broker_id) ||
               ($user->isSubBroker() && $user->subBroker->id === $order->sub_broker_id);
    }

    public function cancel(User $user, Order $order)
    {
        return $user->id === $order->user_id && $order->canBeCancelled();
    }

    public function modify(User $user, Order $order)
    {
        return $user->id === $order->user_id && $order->canBeModified();
    }
}