@extends('admin.layouts.main')

@isset($propertyOption)
    @section('title', 'Редактировать вариант свойства ' . $propertyOption->name)
@else
    @section('title', 'Создать вариант свойства')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($propertyOption)
            <h1>Редактировать свойство <b>{{ $propertyOption->name }}</b></h1>
        @else
            <h1>Добавить вариант свойства</h1>
        @endisset

        <form method="POST" enctype="multipart/form-data"
              @isset($propertyOption)
              action="{{route('property-options.update', [$property, $propertyOption]) }}"
              @else
              action="{{route('property-options.store', $property) }}"
            @endisset
        >
            <div>
                @isset($propertyOption)
                    @method('PUT')
                @endisset
                @csrf
                    <div>
                        <h2>Свойство {{ $property->name }}</h2>
                    </div>
                <br>
                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'name'])
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($propertyOption){{ $propertyOption->name }}@endisset">
                    </div>
                </div>
                <br>
                <button class="btn btn-success">Сохранить</button>
                    <br>
            </div>
        </form>
    </div>
@endsection
