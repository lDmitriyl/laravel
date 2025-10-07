@extends('admin.layouts.main')

@isset($sku)
    @section('title', 'Редактировать товарное предложение ' . $sku ->name)
@else
    @section('title', 'Создать товарное предложение')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($sku)
            <h1>Редактировать Sku <b>{{ $sku->name }}</b></h1>
        @else
            <h1>Добавить Sku</h1>
        @endisset

        <form method="POST" enctype="multipart/form-data"
              @isset($sku)
              action="{{route('skus.update', $sku) }}"
              @else
              action="{{route('skus.store') }}"
            @endisset
        >
            <div>
                @isset($sku)
                    @method('PUT')
                @endisset
                @csrf

                    <div class="input-group row">
                        <label for="code" class="col-sm-2 col-form-label">Код: </label>
                        <div class="col-sm-2">
                            @include('admin.layouts.error', ['fieldName' => 'code'])
                            <input type="text" class="form-control" name="code" id="code"
                                   value="@isset($sku){{ $sku->code }}@endisset">
                        </div>
                    </div>
                    <br>
                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-2">
                        @include('admin.layouts.error', ['fieldName' => 'name'])
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($sku){{ $sku->name }}@endisset">
                    </div>
                </div>
                    <br>
                    <div class="input-group row">
                        <label for="property_id" class="col-sm-2 col-form-label">Свойства товарного предложения: </label>
                        <div class="col-sm-6">
                            <select name="property_id[]" id="property_id" class="js-chosen" multiple>
                                @foreach($properties as $property)
                                    <option value="{{ $property->id }}"
                                            @isset($sku)
                                                @if($sku->properties->contains($property->id))
                                                    selected
                                        @endif
                                        @endisset
                                    >{{ $property->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                <br>
                <button class="btn btn-success">Сохранить</button>
                    <br>
            </div>
        </form>
    </div>
@endsection
