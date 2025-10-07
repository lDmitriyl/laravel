@extends('layouts.main')

@section('title', 'Корзина')

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <nav class="breadcrumbs">
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><span>Cart</span></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            @if(session('order'))

            <div class="col-lg-8 mb-3">
                <div class="cart-content p-3 h-100 bg-white">

                    <div class="table-responsive">
                        <form action="{{ route('updateCart') }}" method="POST">
                            @csrf
                        <table class="table align-middle table-hover">

                            <thead class="table-dark">
                            <tr>
                                <th>Photo</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th><i class="fa-regular fa-trash-can"></i></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($order->products as $product)
                                <tr>
                                    <td class="product-img-td">
                                        <a href="#">
                                            <img src="{{ Storage::url($product->getImages()[0]) }}" alt="">
                                        </a>
                                    </td>
                                    <td>
                                        <a href="#" class="cart-content-title">
                                            {{ $product->name }}
                                        </a>
                                    </td>
                                    <td>{{ $product->price * $product->countInOrder }} BYN</td>
                                    <td>
                                        <input type="number" name="countInOrder[{{ $product->name }}]" min="1" max="999" maxlength="3" value="{{ $product->countInOrder }}"
                                               class="form-control cart-qty"
                                               oninput="this.value=this.value.slice(0,this.maxLength||1);this.value=(this.value   < 1) ? (1) : this.value;">
                                    </td>
                                    <td class="delete-product-cart">
                                        <input class="cart-product" type="hidden" name="product" value="{{ $product->id }}">
                                        <a class="product-cart-delete" href=""><button class="btn btn-danger cart-product">
                                                <i class="fa-regular fa-circle-xmark"></i>
                                            </button></a>

                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="5" class="text-end">
                                    <button class="btn btn-outline-warning">Update Cart</button>
                                </td>
                            </tr>
                            </tfoot>


                        </table>
                        </form>
                    </div>

                </div>
            </div>

            <div class="col-lg-4 mb-3">

                <div class="cart-summary p-3 sidebar">
                    <h5 class="section-title"><span>Cart Summary</span></h5>

                    <div class="d-flex justify-content-between my-3">
                        <h6>Subtotal</h6>
                        <h6>{{ $order->getFullSum() }} BYN</h6>
                    </div>

                    <div class="input-group collapse" id="collapseCoupon">
                        <input type="text" class="form-control" placeholder="Coupon Code">
                        <button class="btn btn-warning">
                            <i class="fa-regular fa-circle-check"></i>
                        </button>
                    </div>

                    <div class="d-flex justify-content-between my-3">
                        <h3>Total</h3>
                        <h3>{{ $order->getFullSum() }} BYN</h3>
                    </div>

                    <div class="d-grid">
                        <a href="{{ route('checkout') }}" class="btn btn-warning">Checkout</a>
                    </div>

                </div>

            </div>
                @else
                Корзина пуста
            @endif

        </div>
    </div>

@endsection
