@extends('layouts.main')

@section('title', 'Фото работ по укладке и монтажу напольного покрытия')
@section('meta_description', 'Фото работ по укладке и монтажу напольного покрытия')
@section('meta_keywords', 'Фото работ по укладке и монтажу напольного покрытия')

@section('content')

    <section class="works" id="works">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>Фото наших работ</span>
                    </h2>
                </div>
            </div>
            <div class="row gy-3 items">
                @foreach($galleryWorks as $work)
                    <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
                        <div class="floors-card">
                            <div class="floor-img mb-3">
                                <img src="{{ Storage::url($work->image) }}" alt="">
                            </div>

                            <div class="floors-title">
                                <h3> <strong>{{ $work->name }}</strong></h3>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

@endsection

