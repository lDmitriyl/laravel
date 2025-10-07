@extends('layouts.main')

@section('title', 'Услуги по укладке и монтажу напольного покрытия')
@section('meta_description', 'Услуги по укладке и монтажу напольного покрытия')
@section('meta_keywords', 'Услуги по укладке и монтажу напольного покрытия')

@section('content')

    <section class="about-us" id="about">
        <div class="container fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>Наши услуги</span>
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <p>Бесплатная консультация.</p>
                    <p>Помощь с выбором материалов и покрытий.</p>
                    <p>Бесплатная доставка.</p>
                    <p>Демонтаж и утилизация старого Пола.</p>
                    <p>Перемещение мебели.</p>
                    <p>Подгонка дверей и дверных коробок под уровень нового Пола.</p>
                    <p>Монтаж напольных покрытий.</p>
                    <p>Монтаж плинтусов.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="works" id="works">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>Производим монтаж напольных покрытия с гарантией</span>
                    </h2>
                </div>
            </div>
            <div class="row gy-3 items">
                @foreach($services as $service)
                    <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
                        <div class="floors-card">
                            <div class="floor-img mb-3">
                                <img src="{{ Storage::url($service->image) }}" alt="">
                            </div>

                            <div class="floors-title">
                                <h3> <strong>{{ $service->name }}</strong></h3>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

@endsection
