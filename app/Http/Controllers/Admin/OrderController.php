<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function orderShow(Order $order): View
    {

        $order = $order::with('products')->where('id', $order->id)->first();

        return view('admin.orders.show', compact('order'));
    }
}
