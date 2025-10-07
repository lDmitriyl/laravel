@extends('admin.layouts.main')

@isset($galleryWork)
    @section('title', 'Редактировать работу ' . $galleryWork->name)
@else
    @section('title', 'Создать нашу работу')
@endisset

@section('content')
    <div class="col-md-12">
        @isset($galleryWork)
            <h1>Редактировать работу <b>{{ $galleryWork->name }}</b></h1>
        @else
            <h1>Добавить работу</h1>
        @endisset
        <form method="POST" enctype="multipart/form-data"
              @isset($galleryWork)
                  action="{{ route('galleryWorks.update', $galleryWork) }}"
              @else
                  action="{{ route('galleryWorks.store') }}"
            @endisset
        >
            <div>
                @isset($galleryWork)
                    @method('PUT')
                @endisset
                @csrf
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
