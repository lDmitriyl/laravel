@extends('admin.layouts.main')

@isset($product)
    @section('title', 'Редактировать товар ' . $product->name)
@else
    @section('title', 'Создать товар')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($product)
            <h1>Редактировать товар <b>{{ $product->name }}</b></h1>
        @else
            <h1>Добавить товар</h1>
        @endisset
        <form id="main-form" method="POST" enctype="multipart/form-data"
              @isset($product)
                  action="{{ route('products.update', [$sku, $product]) }}"
              @else
                  action="{{ route('products.store', $sku) }}"
            @endisset
        >
            <div>
                @isset($product)
                    @method('PUT')
                @endisset
                @csrf
                <div class="input-group row">
                    <label for="code" class="col-sm-2 col-form-label">Код: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'code'])
                        <input type="text" class="form-control" name="code" id="code"
                               value="@isset($product){{ $product->code }}@endisset">
                    </div>
                </div>
                <br>
                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'name'])
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($product){{ $product->name }}@endisset">
                    </div>
                </div>
                <br>
                <div class="input-group row">
                    <label for="price" class="col-sm-2 col-form-label">Цена: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'price'])
                        <input type="text" class="form-control" name="price" id="price"
                               value="@isset($product){{ $product->price }}@endisset">
                    </div>
                </div>
                <br>

                <div class="input-group row">
                    <label for="recommended" class="col-sm-2 col-form-label">Рекомендованный: </label>
                    <div class="col-sm-6">

                        <input type="text" class="form-control" name="recommended" id="recommended"
                               value="@isset($product){{ $product->recommended }}@endisset">
                    </div>
                </div>
                <br>

                <div class="input-group row">
                    <label for="category_id" class="col-sm-2 col-form-label">Категория: </label>
                    <div class="col-sm-6">
                        <select name="category_id" id="category_id" class="form-control">
                            @include('admin.categories._categories')
                        </select>
                    </div>
                </div>
                <br>
                <div class="input-group row">
                    <label for="description" class="col-sm-2 col-form-label">Описание: </label>
                    <div class="col-sm-6">
                        <textarea name="description" id="description" cols="72"
                                  rows="7">@isset($product){{ $product->description }}@endisset</textarea>
                    </div>
                </div>
                    <br>
                    <div class="input-group row">
                        <label for="meta_title" class="col-sm-2 col-form-label">Meta_title: </label>
                        <div class="col-sm-6">
                            @include('admin.layouts.error', ['fieldName' => 'meta_title'])
                            <input type="text" class="form-control" name="meta_title" id="meta_title"
                                   value="@isset($product){{ $product->meta_title }}@endisset">
                        </div>
                    </div>
                    <br>
                    <div class="input-group row">
                        <label for="meta_keywords" class="col-sm-2 col-form-label">Meta_keywords: </label>
                        <div class="col-sm-6">
                            @include('admin.layouts.error', ['fieldName' => 'meta_keywords'])
                            <input type="text" class="form-control" name="meta_keywords" id="meta_keywords"
                                   value="@isset($product){{ $product->meta_keywords }}@endisset">
                        </div>
                    </div>
                    <br>
                    <div class="input-group row">
                        <label for="meta_description" class="col-sm-2 col-form-label">Meta_description: </label>
                        <div class="col-sm-6">
                        <textarea name="meta_description" id="meta_description" cols="72"
                                  rows="7">@isset($product){{ $product->meta_description }}@endisset</textarea>
                        </div>
                    </div>
                <br>
                    @foreach ($sku->properties as $property)
                        <div class="input-group row">
                            <label for="property_option_id[{{ $property->id }}]" class="col-sm-2 col-form-label">{{ $property->name }}: </label>
                            <div class="col-sm-6">
                                <select name="property_option_id[{{ $property->id }}]" class="js-chosen" id="property_option_id">
                                    <option value=""></option>
                                    @foreach($property->propertyOptions as $propertyOption)
                                        <option value="{{ $propertyOption->id }}"
                                                @isset($product)
                                                    @if($product->propertyOptions->contains($propertyOption->id))
                                                        selected
                                            @endif
                                            @endisset
                                        >{{ $propertyOption->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endforeach
                    <br>
                <div class="input-group row">
                    <div class="vg-element vg-full vg-box-shadow img_wrapper">
                        <div class="vg-wrap vg-element vg-full">
                            <div class="vg-wrap vg-element vg-full">
                                <div class="vg-element vg-full vg-left">
                                    <span class="vg-header">Картинки товара:</span>
                                </div>
                            </div>
                            <div class="vg-wrap vg-element vg-full gallery_container">
                                <label class="vg-dotted-square vg-center">
                                    <img src="{{ asset('assets/img/plus.png') }}" alt="plus">
                                    <input class="gallery_img" style="display: none;" type="file" name="gallery_img[]" multiple>
                                </label>
                                @isset($product)
                                    @if($product->image)
                                        @foreach($product->getImages() as $img)
                                        <a href="{{ route('delete.img', [$product, $sku, base64_encode($img)]) }}" class="vg-dotted-square vg-center">
                                            <img class="vg_delete" src="{{ Storage::url($img) }}" height="100%" width="100%">
                                        </a>
                                        @endforeach
                                        @endif
                                @endisset
                                @php
                                for($i = 0; $i < 2; $i++){
                                    echo ' <div class="vg-dotted-square vg-center empty_container"></div>';
                                }
                                @endphp

                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <button class="btn btn-success">Сохранить</button>
                    <br>
            </div>
        </form>
    </div>
@endsection
