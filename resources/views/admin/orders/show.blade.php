@extends('admin.layouts.main')

@section('title', 'Заказы')

@section('content')
    <div class="py-4">
        <div class="container">
            <div class="justify-content-center">
                <div class="panel">
                    <h1>Заказ №{{ $order->id }}</h1>
                    <p>Заказчик: <b>{{ $order->name }}</b></p>
                    <p>Номер телефона: <b>{{ $order->phone }}</b></p>
                    <p>Адресс: <b>{{ $order->address }}</b></p>
                    <p>Комментарий: {{ $order->comment }}</p>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Название</th>
                            <th>Кол-во</th>
                            <th>Цена</th>
                            <th>Стоимость</th>
                        </tr>
                        </thead>
                        <tbody>


                        @foreach ($order->products as $product)
                            <tr>
                                <td>
                                    <a href="{{ route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code, $product->id]) }}">
                                        <img style="width: 50px"  src="{{ Storage::url($product->getImages()[0]) }}">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td>{{ $product->pivot->count }}</td>
                                <td>{{ $product->pivot->price }} BYN</td>
                                <td>{{ $product->pivot->price * $product->pivot->count }} BYN</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3">Общая стоимость:</td>
                            <td>{{ $order->sum }} BYN</td>
                        </tr>
                        </tbody>
                    </table>
                    <br>
                </div>
            </div>
        </div>
    </div>
@endsection
