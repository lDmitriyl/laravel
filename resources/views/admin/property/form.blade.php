@extends('admin.layouts.main')

@isset($property->id)
    @section('title', 'Редактировать свойство ' . $property->name)
@else
    @section('title', 'Создать свойство')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($property->id)
            <h1>Редактировать Свойство <b>{{ $property->name }}</b></h1>
        @else
            <h1>Добавить Категорию</h1>
        @endisset

        <form method="POST" enctype="multipart/form-data"
              @isset($property->id)
                  action="{{ route('properties.update', $property) }}"
              @else
                  action="{{ route('properties.store') }}"
            @endisset
        >
            <div>
                @isset($property->id)
                    @method('PUT')
                @endisset
                @csrf
                <br>

                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'name'])
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($property->id){{ $property->name }}@endisset">
                    </div>
                </div>
                    <br>

                    <div class="input-group row">
                        <label for="order_prop" class="col-sm-2 col-form-label">Сорт: </label>
                        <div class="col-sm-6">
                            @include('admin.layouts.error', ['fieldName' => 'order_prop'])
                            <input type="text" class="form-control" name="order_prop" id="order_prop"
                                   value="@if(isset($property->order_prop)) {{ $property->order_prop }}@else {{ 0 }}@endif">
                        </div>
                    </div>

                <br>
                <button class="btn btn-success">Сохранить</button>
                    <br>
            </div>
        </form>
    </div>
@endsection
