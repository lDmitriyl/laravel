@extends('layouts.main')

@section('title', 'Купить напольные покрытия. Укладка, монтаж  напольного покрытия')
@section('meta_description', 'Купить напольное покрытие. Укладка, монтаж  напольного покрытия')
@section('meta_keywords', 'Напольные покрытие, пол, Укладка, монтаж  напольного покрытия')

@section('content')
    <div id="carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="1" aria-label="Slide 2" ></button>
            <button type="button" data-bs-target="#carousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="8000">
                <img data-src="assets/img/slider/7.jpg" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                    <div class="carousel-content d-flex flex-column carousel-content-slide1">
                        <h1 style="color: yellow">При покупке пола у нас</h1>
                        <h1 style="color: yellow">скидка на укладку</h1>
                        <h1 style="color: red"><strong>20%</strong></h1>
                    </div>
                </div>
            </div>
            <div class="carousel-item" >
                <img data-src="assets/img/slider/8.jpg" loading="lazy" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                    <div class="carousel-content p-2">
                        <div class="carousel-title">
                            <p>Профессионально</p>
                            <h1>Укладка ламината</h1>
                            <h1 style="color: yellow">в Минске</h1>
                        </div>
                        <div class="carousel-description">
                            <p>а так же:</p>
                            <h4>Паркета</h4>
                            <h4>Паркетной доски</h4>
                            <h4>Пробкового пола</h4>
                            <h4>Кварцвиниловой плитки</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img data-src="assets/img/slider/9.jpg" loading="lazy" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                    <div class="carousel-content carousel-content-slide3">
                        <h1 style="color: yellow">Бесплатная доставка!
                            Поможем подобрать
                            материалы</h1>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <section class="galleryWorks" id="galleryWorks">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>Фото наших работ</span>
                    </h2>
                </div>
            </div>

            <div class="owl-carousel owl-theme owl-carousel-full">

                @foreach($galleryWorks as $foto)

                    <div class="floors-card">
                        <div class="floor-img mb-3">
                            <img data-src="{{ Storage::url($foto->image) }}" alt="">
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <section class="featured-products" id="products">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>Рекомендуемые товары</span>
                    </h2>
                </div>
            </div>

            <div class="row">

                @foreach($products as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <div class="product-card">
                            <div class="product-thumb">
                                <a href="{{ route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code]) }}">
                                    <img data-src="{{ Storage::url($product->getImages()[0]) }}" alt="">
                                </a>
                            </div>
                            <div class="product-details">
                                <h4>
                                    <a href="{{ route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code]) }}">{{ $product->name }}</a>
                                </h4>
                                <p class="product-excerpt">{{ $product->description }}</p>
                                <div class="product-bottom-details d-flex justify-content-between">
                                    <div class="product-price">
                                        {{ $product->price }} BYN/m2
                                    </div>
                                    <div class="product-links">
                                        <form class="input-group" action="{{ route('addToCart', $product) }}" method="POST">
                                            @csrf
                                        <button href="#" class="btn btn-outline-secondary add-to-cart"><i
                                                class="fas fa-shopping-cart"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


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
            @foreach($works as $work)
                <div class="col-lg-4 col-md-4 col-sm-6 mb-3">
                    <div class="floors-card">
                        <div class="floor-img mb-3">
                            <img data-src="{{ Storage::url($work->image) }}" alt="">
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

    <section class="about-us" id="about">
        <div class="container fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>О нас</span>
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <p>Мы предлагаем полный цикл работ: от демонтажа старого пола и до укладки финишного напольного покрытия.</p>
                    <p>Чтобы добиться наивысшего качества, над каждым проектом работают специалисты узкого профиля.</p>
                    <p>Наличие всех необходимых материалов, профессионального оборудования, позволяет исполнять заказы в срок.</p>
                    <p>Мы уверены в качестве оказываемых услуг.</p>
                </div>
            </div>
        </div>
    </section>

@endsection
