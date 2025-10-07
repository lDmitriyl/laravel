@extends('layouts.main')

@section('title', 'Подтвердить заказ')

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <nav class="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><span>Checkout</span></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid">

        <form action="{{ route('cartConfirm') }}" method="post" class="needs-validation" novalidate>
            @csrf

            <div class="row">

                <div class="col-lg-8 mb-3">
                    <div class="Checkout p-3 h-100 bg-white">

                        <h1 class="section-title h5"><span>Billing address</span></h1>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" class="form-control"
                                       value="@if($user != ''){{ $user->name }}@endif"
                                       placeholder="John Doe" aria-label="Name" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                       value="@if($user != ''){{ $user->email }}@endif"
                                       placeholder="doe@mail.com" aria-label="Email" required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" name="phone" id="phone" class="form-control"
                                       value="@if($user != ''){{ $user->phone }}@endif"
                                       placeholder="+123456789" aria-label="Phone" required>
                            </div>

                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" name="address" id="address" class="form-control"
                                       value="@if($user != ''){{ $user->address }}@endif"
                                       placeholder="Street, house num, flat num" aria-label="Address" required>
                            </div>

                            <div class="col">
                                <label for="comment" class="form-label">Comment</label>
                                <textarea class="form-control" name="comment" id="comment" rows="3"
                                          placeholder="Order note..."></textarea>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="col-lg-4 mb-3">

                    <div class="cart-summary p-3 sidebar h-100">
                        <h5 class="section-title"><span>Order total</span></h5>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($order->products as $product)
                                    <tr>
                                        <td>
                                            {{ $product->name }}
                                            <small>({{ $product->price }} BYN)  x {{ $product->countInOrder }}</small>
                                        </td>
                                        <td class="text-end">{{ $product->price * $product->countInOrder }} BYN</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr>
                                    <td colspan="2" class="text-end">{{ $order->getFullSum() }} BYN</td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-warning">Checkout</button>
                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
