@extends('admin.layouts.main')

@section('title', 'Наши работы')

@section('content')
    <div class="col-md-12">
        <h1>Товары</h1>
        <table class="table">
            <tbody>
            <tr>
                <th>
                    #
                </th>
                <th>
                    Название
                </th>
                <th>
                    Действия
                </th>
            </tr>
            @foreach($galleryWorks as $work)
                <tr>
                    <td>{{ $work->id}}</td>
                    <td>{{ $work->name }}</td>
                    <td></td>
                    <td></td>
                    <td>
                        <div class="btn-group" role="group">
                            <form action="{{ route('galleryWorks.destroy', $work) }}" method="POST">
                                <a class="btn btn-success" type="button"
                                   href="{{ route('galleryWorks.show', $work) }}">Открыть</a>
                                <a class="btn btn-warning" type="button"
                                   href="{{ route('galleryWorks.edit', $work) }}">Редактировать</a>
                                @csrf
                                @method('DELETE')
                                <input class="btn btn-danger" type="submit" value="Удалить"></form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $galleryWorks->links() }}
        <a class="btn btn-success" type="button" href="{{ route('galleryWorks.create') }}">Добавить работу</a>
    </div>
@endsection
