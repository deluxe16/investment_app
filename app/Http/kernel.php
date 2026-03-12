protected $routeMiddleware = [
    // ... other middleware
    'user.type' => \App\Http\Middleware\CheckUserType::class,
    'broker' => \App\Http\Middleware\CheckBroker::class,
    'sub.broker' => \App\Http\Middleware\CheckSubBroker::class,
    'customer' => \App\Http\Middleware\CheckCustomer::class,
    'kyc' => \App\Http\Middleware\CheckKycStatus::class,
];