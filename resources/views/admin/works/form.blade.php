@extends('admin.layouts.main')

@isset($work)
    @section('title', 'Редактировать работу ' . $work->name)
@else
    @section('title', 'Создать нашу работу')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($work)
            <h1>Редактировать работу <b>{{ $work->name }}</b></h1>
        @else
            <h1>Добавить работу</h1>
        @endisset
        <form method="POST" enctype="multipart/form-data"
              @isset($work)
                  action="{{ route('works.update', $work) }}"
              @else
                  action="{{ route('works.store') }}"
            @endisset
        >
            <div>
                @isset($work)
                    @method('PUT')
                @endisset
                @csrf
                <div class="input-group row">
                    <label for="code" class="col-sm-2 col-form-label">Код: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'code'])
                        <input type="text" class="form-control" name="code" id="code"
                               value="@isset($work){{ $work->code }}@endisset">
                    </div>
                </div>
                <br>
                <div class="input-group row">
                    <label for="name" class="col-sm-2 col-form-label">Название: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'name'])
                        <input type="text" class="form-control" name="name" id="name"
                               value="@isset($work){{ $work->name }}@endisset">
                    </div>
                </div>
                <br>
                <div class="input-group row">
                    <label for="menu_name" class="col-sm-2 col-form-label">Название в меню: </label>
                    <div class="col-sm-6">
                        @include('admin.layouts.error', ['fieldName' => 'menu_name'])
                        <input type="text" class="form-control" name="menu_name" id="menu_name"
                               value="@isset($work){{ $work->menu_name }}@endisset">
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
            </div>
        </form>
    </div>
@endsection
