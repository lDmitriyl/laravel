@extends('layouts.main')

@section('title', $product->meta_title ?? $product->name)
@section('meta_description', $product->meta_description ?? $product->name)
@section('meta_keywords', $product->meta_keywords ?? $product->name)

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <nav class="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>

                        @if(is_countable($breadcrumbs))
                            @foreach($breadcrumbs as $breadcrumb)
                                <li><a href="{{ route('category', $breadcrumb->code) }}">{{ $breadcrumb->name }}</a></li>
                            @endforeach
                        @endif
                        <li><a href="{{ route('category', $category->code) }}">{{ $category->name }}</a></li>
                        <li><span>{{ $product->name }}</span></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-md-5 col-lg-4 mb-3">
                <div class="bg-white h-100">
                    <div id="carouselExampleFade" class="carousel carousel-dark slide carousel-fade">
                        <div class="carousel-inner">

                            @foreach($product->getImages() as $key=>$image)

                                @if($key == 0)
                                    <div class="carousel-item active">
                                        <a href="{{ Storage::url($image) }}" data-fancybox="group"><img src="{{ Storage::url($image) }}" class="d-block w-100 product-carousel"
                                             alt="..."></a>
                                    </div>
                                @endif
                                    <div class="carousel-item">
                                        <a href="{{ Storage::url($image) }}" data-fancybox="group"><img src="{{ Storage::url($image) }}" class="d-block w-100 product-carousel"
                                             alt="..."></a>
                                    </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button"
                                data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button"
                                data-bs-target="#carouselExampleFade" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-7 col-lg-8 mb-3">
                <div class="bg-white product-content p-3 h-100">
                    <h1 class="section-title h3"><span>{{ $product->name }}</span></h1>

                    <div class="product-price">
                        {{ $product->price }} BYN/m2
                    </div>
                    <div class="product-add2cart">
                        <form class="input-group" action="{{ route('addToCart', $product) }}" method="POST">
                            @csrf
                            <input type="number" class="form-control" name="count" value="1" min="1">
                            <button class="btn btn-warning"><i class="fas fa-shopping-cart"></i> Add to
                                cart</button>
                        </form>
                    </div>

                    <div class="row mt-5">
                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-solid fa-shield-halved"></i> Гарантия
                                    </h5>
                                    <ul class="list-unstyled">
                                        <li>Возвращение товара в течение 14 дней</li>
                                        <li>Гарантия качества</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-solid fa-truck-fast"></i> Доставка</h5>
                                    <ul class="list-unstyled">
                                        <li>Доставка по Минску и минской области</li>
                                        <li>Самовывоз</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-regular fa-credit-card"></i> Оплата</h5>
                                    <ul class="list-unstyled">
                                        <li>Наличный рассчет</li>
                                        <li>Безналичный рассчет</li>
                                        <li>VISA/MasterCard</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="product-content-details bg-white p-4">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="features-tab" data-bs-toggle="tab"
                                    data-bs-target="#features-tab-pane" type="button" role="tab"
                                    aria-controls="features-tab-pane" aria-selected="true">Опции
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="features-tab-pane" role="tabpanel"
                             aria-labelledby="features-tab" tabindex="0">
                            <table class="table">
                                <tbody>
                                @php $flag = 0; @endphp

                                @isset($product->sku->properties)

                                @foreach($product->propertyOptions as $propertyOption)

                                    @if($flag % 2)
                                        <tr>
                                            <th scope="row">{{ $propertyOption->property->name }}</th>
                                            <td>{{ $propertyOption->name }}</td>
                                        </tr>
                                    @else
                                        <tr style="background-color: #d3cfcf">
                                            <th scope="row">{{ $propertyOption->property->name }}</th>
                                            <td>{{ $propertyOption->name }}</td>
                                        </tr>
                                    @endif

                                    @php $flag++; @endphp
                                @endforeach

                                @endisset

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="new-products">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="section-title">
                        <span>Рекомендуемые товары</span>
                    </h2>
                </div>
            </div>

            <div class="owl-carousel owl-theme owl-carousel-full">
                @foreach($recommendedProducts as $recProduct)
                    <div class="product-card">
                        <div class="product-thumb">
                            <a href="{{ route('product', [isset($category->code) ? $category->code : $recProduct->category->code, $recProduct->code]) }}"><img
                                    src="{{ Storage::url($recProduct->getImages()[0]) }}" alt="">
                            </a>
                        </div>
                        <div class="product-details">
                            <h4>
                                <a href="{{ route('product', [isset($category->code) ? $category->code : $recProduct->category->code, $recProduct->code]) }}">{{ $recProduct->name }}</a>
                            </h4>
                            <p class="product-excerpt">{{ $recProduct->description }}</p>
                            <div class="product-bottom-details d-flex justify-content-between">
                                <div class="product-price">
                                    {{ $recProduct->price }} BYN/m2
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

@endsection
