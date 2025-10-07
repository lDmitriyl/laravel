@extends('admin.layouts.main')

@section('title', 'Sku ' . $sku->name)

@section('content')
    <div class="col-md-12">
        <h1>Pro {{ $sku->name }}</h1>
        <table class="table">
            <tbody>
            <tr>
                <th>
                    Поле
                </th>
                <th>
                    Значение
                </th>
            </tr>
            <tr>
                <td>ID</td>
                <td>{{ $sku->id }}</td>
            </tr>
            <tr>
                <td>Код</td>
                <td>{{ $sku->code }}</td>
            </tr>
            <tr>
                <td>Имя</td>
                <td>{{ $sku->name }}</td>
            </tr>
            </tbody>
        </table>
    </div>
@endsection
