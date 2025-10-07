<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Interfaces\CartRepositoryInterface;

class CartRepository implements CartRepositoryInterface
{

    public function saveOrder(array $data, Order $order): Order
    {

        $products = $order->products;

        $order = Order::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'status' => $data['status'],
            'comment' => $data['comment'],
            'user_id' => $order['user_id'] ?? null,
            'sum' => $order->getFullSum(),
        ]);

        foreach ($products as $productInOrder){

            $order->products()->attach($productInOrder, [
                'count' => $productInOrder->countInOrder,
                'price' => $productInOrder->price
            ]);
        }

        session()->forget('order');

        return $order;
    }

}
