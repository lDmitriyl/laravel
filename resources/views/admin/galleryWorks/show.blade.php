@extends('admin.layouts.main')

@section('title', 'Работа ' . $galleryWork->name)

@section('content')
    <div class="col-md-12">
        <h1>{{ $galleryWork->name }}</h1>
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
                <td>{{ $galleryWork->id}}</td>
            </tr>
            <tr>
                <td>Картинка</td>
                <td><img src="{{ Storage::url($galleryWork->image) }}" height="100px"></td>
            </tr>

            </tbody>
        </table>
    </div>
@endsection
