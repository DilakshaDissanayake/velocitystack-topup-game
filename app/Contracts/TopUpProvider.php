<?php

namespace App\Contracts;

use App\Models\Order;

interface TopUpProvider
{
    public function deliver(Order $order): array;
}
