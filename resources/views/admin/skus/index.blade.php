@extends('admin.layouts.main')

@section('title', 'Товарные предложения')

@section('content')
    <div class="col-md-12">
        <h1>Товарные предложения</h1>
        <table class="table">
            <tbody>
            <tr>
                <th>
                    #
                </th>
                <th>
                    Товарное предложение (свойства)
                </th>
                <th>
                    Действия
                </th>
            </tr>
            @foreach($skus as $sku)
                <tr>
                    <td>{{ $sku->id }}</td>
                    <td>{{ $sku->name }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <form action="{{ route('skus.destroy', $sku) }}" method="POST">
                                <a class="btn btn-primary" type="button"
                                   href="{{ route('products.index', $sku) }}">Товары</a>
                                <a class="btn btn-success" type="button" href="{{ route('skus.show', $sku) }}">Открыть</a>
                                <a class="btn btn-warning" type="button" href="{{ route('skus.edit', $sku) }}">Редактировать</a>
                                @csrf
                                @method('DELETE')
                                <input class="btn btn-danger" type="submit" value="Удалить">
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $skus->links() }}
        <a class="btn btn-success" type="button"
           href="{{ route('skus.create') }}">Добавить Sku</a>
    </div>
@endsection
