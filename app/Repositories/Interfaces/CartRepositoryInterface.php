<?php

namespace App\Repositories\Interfaces;

use App\Models\Order;

interface CartRepositoryInterface
{
    public function saveOrder(array $data, Order $order): Order;
}
