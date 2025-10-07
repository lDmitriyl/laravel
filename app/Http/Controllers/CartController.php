<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Jobs\OrderJob;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{

    public function getCart(CartService $cartService): View
    {

        $order = $cartService->getOrder();

        return view('cart', compact('order'));
    }

    public function addToCart(Request $request, Product $product, CartService $cartService): RedirectResponse
    {

       $cartService->createOrder()->addProduct($product, $request->count);

       session()->flash('success', 'Добавлен товар ' . $product->name);

       return back();

    }

    public function updateCart(Request $request, CartService $cartService): RedirectResponse
    {

        $cartService->updateOrder($request->all()['countInOrder']);

        return back();
    }

    public function removeOneProductFromCart(Product $product, CartService $cartService): RedirectResponse
    {

        $cartService->removeCountProduct($product);

        session()->flash('warning', 'Удалён товар ' . $product->name);

        return back();

    }

    public function removeProductFromCart(Product $product, CartService $cartService): void
    {

        $cartService->removeProduct($product);
    }

    public function checkout(CartService $cartService): View
    {

        $order = $cartService->getOrder();

        $user = Auth::check() ? Auth::user() : "";

        return view('checkout', compact('order', 'user'));

    }

    public function cartConfirm(CartRequest $request, CartService $cartService): RedirectResponse
    {

        $cartDTO= $request->toDTO();

        $order = $cartService->saveOrder($cartDTO);

        OrderJob::dispatch($order)->onQueue('emails');

        session()->flash('success', 'Ваш заказ №'. $order->id . ' принят на обработку');

        return redirect()->route('home');

    }
}
