<?php

namespace App\Services;

use App\DTOs\CartDTO;
use App\Models\Order;
use App\Models\Product;
use App\Repositories\Interfaces\CartRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class CartService
{
    protected mixed $order;
    public function __construct(
        public CartRepositoryInterface $cartRepository,
    ){

        $this->order = session('order');
    }

    public function createOrder(): CartService
    {

        if(is_null($this->order)){

            $data = [];

            if(Auth::check()){
                $data['user_id'] = Auth::id();
            }

            $this->order = new Order($data);

            session(['order' => $this->order]);

        }

        return $this;
    }

    public function getOrder()
    {
        return $this->order;
    }
    public function addProduct(Product $product, $count): void
    {

        if($this->order->products->contains($product)){

            $productInOrder = $this->order->products->where('id', $product->id)->first();

            $count ? $productInOrder->countInOrder = $productInOrder->countInOrder + $count : $productInOrder->countInOrder ++;

        }else{

            $count ? $product->countInOrder = $count : $product->countInOrder = 1;

            $this->order->products->push($product);
        }
    }


    public function removeCountProduct(Product $product): void
    {

        if($this->order->products->contains($product)) {

            $productInOrder = $this->order->products->where('id', $product->id)->first();

            if ($productInOrder->countInOrder < 2) {

                $this->order->products->pull($this->order->products->search($productInOrder));

            } else {

                $productInOrder->countInOrder--;
            }

            if($this->order->products->isEmpty()) session()->forget('order');
        }
    }

    public function removeProduct(Product $product): void
    {

        if($this->order->products->contains($product)) {

            $productInOrder = $this->order->products->where('id', $product->id)->first();

            $this->order->products->pull($this->order->products->search($productInOrder));

        }

        if($this->order->products->isEmpty()) session()->forget('order');
    }

    public function updateOrder($products): void
    {

        foreach ($this->order->products as $product){

            if(array_key_exists($product->name, $products)){
                $product->countInOrder = $products[$product->name];
            }
        }
    }

    public function saveOrder(CartDTO $cartDTO): Order
    {

        return $this->cartRepository->saveOrder($cartDTO->toArray(), $this->order);
    }

}
