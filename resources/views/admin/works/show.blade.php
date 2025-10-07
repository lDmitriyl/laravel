@extends('admin.layouts.main')

@section('title', 'Работа ' . $work->name)

@section('content')
    <div class="col-md-12">
        <h1>{{ $work->name }}</h1>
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
                <td>{{ $work->id}}</td>
            </tr>
            <tr>
                <td>Название</td>
                <td>{{ $work->name }}</td>
            </tr>
            <tr>
                <td>Картинка</td>
                <td><img src="{{ Storage::url($work->image) }}" height="100px"></td>
            </tr>

            </tbody>
        </table>
    </div>
@endsection
