@extends('layouts.main')


@switch($service->code)

    @case('laminat')

        @section('title', 'Укладка монтаж ламината в Минске по выгодной цене')
        @section('meta_description', 'Укладка монтаж ламината в Минске по выгодной цене')
        @section('meta_keywords', 'Укладка монтаж ламината в Минске по выгодной цене')

    @case('kvartsvinilovaya-plitka')

        @section('title', 'Укладка/монтаж кварц-винилового пола в Минске по выгодной цене.')
        @section('meta_description', 'Укладка/монтаж кварц-винилового пола в Минске по выгодной цене.')
        @section('meta_keywords', 'Укладка/монтаж кварц-винилового пола в Минске по выгодной цене.')

    @case('parketnaya-doska')

        @section('title', 'Укладка/монтаж паркетной доски в Минске по выгодной цене.')
        @section('meta_description', 'Укладка/монтаж паркетной доски в Минске по выгодной цене.')
        @section('meta_keywords', 'Укладка/монтаж паркетной доски в Минске по выгодной цене.')

    @case('parket')

        @section('title', 'Укладка/монтаж паркета в Минске по выгодной цене.')
        @section('meta_description', 'Укладка/монтаж паркета в Минске по выгодной цене.')
        @section('meta_keywords', 'Укладка/монтаж паркета в Минске по выгодной цене.')

    @case('probkoviy-pol')

        @section('title', 'Укладка/монтаж пробкового пола в Минске по выгодной цене.')
        @section('meta_description', 'Укладка/монтаж пробкового пола в Минске по выгодной цене.')
        @section('meta_keywords', 'Укладка/монтаж пробкового пола в Минске по выгодной цене.')

    @case('demontazh-montazh-plintusa')

        @section('title', 'Демонтаж-монтаж плинтуса в Минске по выгодной цене.')
        @section('meta_description', 'Демонтаж-монтаж плинтуса в Минске по выгодной цене.')
        @section('meta_keywords', 'Демонтаж-монтаж плинтуса в Минске по выгодной цене.')

    @default

@endswitch

@section('content')
    <section class="about-us">
        <div class="container fluid">
            <div class="row mb-5 d-flex">
                <div class="col-md-6 ms-4" id="service-img">
                    <img class="services-img" src="{{ asset('assets/img/services/stroi.avif') }}" alt="">
                </div>

                <div class="col-md-5">
                    <div class="col-md-12 p-5 form-services">

                        <div class="form-services-header">
                            <p class="form-services-header-text">
                                Заказать консультацию
                            </p>
                        </div>
                        <form class="form-services-form" action="{{ route('toTelegram') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Имя:</label>
                                <input type="text" name="name" class="form-control" id="name">
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Телефон*:</label>
                                <input type="tel" name="phone" class="form-control" id="phone"
                                       pattern="\+{1,1}375-{0,1}\s{0,1}[0-9]{2}-{0,1}\s{0,1}[0-9]{3}-{0,1}\s{0,1}[0-9]{2}-{0,1}\s{0,1}[0-9]{2}"
                                       placeholder="+375-29-453-45-45(+375294534545)">
                            </div>
                            <button type="submit" class="btn btn-success form-services-btn">Отправить</button>
                        </form>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="services-title">
                        @if($service->code === 'laminat')
                            <h1>Укладка/монтаж ламината в Минске по выгодной цене.</h1>
                        @elseif($service->code === 'kvartsvinilovaya-plitka')
                            <h1>Укладка/монтаж кварц-винилового пола в Минске по выгодной цене.</h1>
                        @elseif($service->code === 'parketnaya-doska')
                            <h1>Укладка/монтаж паркетной доски в Минске по выгодной цене.</h1>
                        @elseif($service->code === 'parket')
                            <h1>Укладка/монтаж паркета в Минске по выгодной цене.</h1>
                        @elseif($service->code === 'probkoviy-pol')
                            <h1>Укладка/монтаж пробкового пола в Минске по выгодной цене.</h1>
                        @elseif($service->code === 'demontazh-montazh-plintusa')
                            <h1>Демонтаж-монтаж плинтуса в Минске по выгодной цене.</h1>
                        @endif
                    </div>

                    <div class="services-low-price">
                        <p>При заказе материалов в нашем интернет-магазине скидка на монтаж -20%</p>
                    </div>

                    @if($service->code === 'laminat')
                        <div class="services-link-catalog">
                            <a href="{{ route('category', 'laminat') }}">Большое предложение коллекций ламината в нашем
                                интернет-магазине</a>
                        </div>
                    @elseif($service->code === 'kvartsvinilovaya-plitka')
                        <div class="services-link-catalog">
                            <a href="{{ route('category', 'vinilovye-poly') }}">Большое предложение коллекций
                                кварц-виниловых полов в нашем интернет-магазине</a>
                        </div>
                    @endif
                </div>
            </div>

            <section class="advantages" id="advantages">
                <div class="container-fluid">
                    <div class="row mb-5">
                        <div class="col-12">
                            <h2 class="section-title">
                                <span>Наши преимущества</span>
                            </h2>
                        </div>
                    </div>

                    <div class="row gy-3 items">
                        <div class="col-lg-3 col-sm-6">
                            <div class="item">
                                <p>
                                    <i class="fas fa-shipping-fast"></i>
                                </p>
                                <p>Прямые поставки от производителей</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="item">
                                <p>
                                    <i class="fas fa-cubes"></i>
                                </p>
                                <p>Широкий ассортимент товаров.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="item">
                                <p>
                                    <i class="fas fa-hand-holding-usd"></i>
                                </p>
                                <p>Приятные и конкурентные цены</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="item">
                                <p>
                                    <i class="fa-solid fa-user-graduate"></i>
                                </p>
                                <p>Консультации от профессионалов</p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <div class="row">
                <div class="col-md-6">
                    <img class="services-img" src="{{ asset('assets/img/services/montag-pola.webp') }}" alt="">
                </div>
                <div class="col-md-5 mt-3 ms-2 ourServices">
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
            <div class="row">
                <div class="col-md-12">
                    <div class="services-link-ourWorks">
                        <a href="{{ route('ourWorks') }}">Фото наших работ</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
