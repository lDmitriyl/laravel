@extends('admin.layouts.main')

@isset($category->id)
    @section('title', 'Редактировать категорию ' . $category->name)
@else
    @section('title', 'Создать категорию')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($category->id)
            <h1>Редактировать Категорию <b>{{ $category->name }}</b></h1>
        @else
            <h1>Добавить Категорию</h1>
        @endisset

        <form method="POST" enctype="multipart/form-data"
              @isset($category->id)
                  action="{{ route('categories.update', $category) }}"
              @else
                  action="{{ route('categories.store') }}"
            @endisset
        >
            <div>
                @isset($category->id)
                    @method('PUT')
                @endisset
                @csrf
                <div class="input-group row">
                    <label for="code" class="col-sm-2 col-form-label">Код: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'code'])
                        <input type="text" class="form-control" name="code" id="code"
                               value="@isset($category->id){{ $category->code }}@endisset">
                    </div>
                </div>
                <br>
                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'name'])
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($category->id){{ $category->name }}@endisset">
                    </div>
                </div>
                <br>
                <div class="input-group row">
                    <label for="description" class="col-sm-2 col-form-label">Описание: </label>
                    <div class="col-sm-6">
                        @error('description')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <textarea name="description" id="description" cols="72"
                                  rows="7">@isset($category->id){{ $category->description }}@endisset</textarea>
                    </div>
                </div>
                <br>
                    <div class="input-group row">
                        <label for="category_id" class="col-sm-2 col-form-label">Категория: </label>
                        <div class="col-sm-6">
                    <select name="parent_id" class="form-control">
                        <option value="0">-- без родительской</option>
                        @include('admin.categories._categories')
                    </select>
                        </div>
                    </div>

                    <br>
                    <div class="input-group row">
                        <label for="meta_title" class="col-sm-2 col-form-label">Meta_title: </label>
                        <div class="col-sm-6">
                            @include('admin.layouts.error', ['fieldName' => 'meta_title'])
                            <input type="text" class="form-control" name="meta_title" id="meta_title"
                                   value="@isset($category->id){{ $category->meta_title }}@endisset">
                        </div>
                    </div>
                    <br>
                    <div class="input-group row">
                        <label for="meta_keywords" class="col-sm-2 col-form-label">Meta_keywords: </label>
                        <div class="col-sm-6">
                            @include('admin.layouts.error', ['fieldName' => 'meta_keywords'])
                            <input type="text" class="form-control" name="meta_keywords" id="meta_keywords"
                                   value="@isset($category->id){{ $category->meta_keywords }}@endisset">
                        </div>
                    </div>
                    <br>
                    <div class="input-group row">
                        <label for="meta_description" class="col-sm-2 col-form-label">Meta_description: </label>
                        <div class="col-sm-6">
                        <textarea name="meta_description" id="meta_description" cols="72"
                                  rows="7">@isset($category->id){{ $category->meta_description }}@endisset</textarea>
                        </div>
                    </div>

                <br>
                <div class="input-group row">
                    <label for="image" class="col-sm-2 col-form-label">Картинка: </label>
                    <div class="col-sm-10">
                        <label class="btn btn-default btn-file">
                            Загрузить <input type="file" style="display: none;" name="image" id="image">
                        </label>
                    </div>
                </div>
                <br>
                <button class="btn btn-success">Сохранить</button>
                    <br>
            </div>
        </form>
    </div>
@endsection
