@extends('layouts.main')

@section('title', 'Список товаров')

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <nav class="breadcrumbs">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><span>Каталог товаров</span></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-3 col-md-4">
                <div class="sidebar">

                    <button class="btn btn-warning w-100 text-start collapse-filters-btn mb-3" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseFilters" aria-expanded="false"
                            aria-controls="collapseExample">
                        <i class="fa-solid fa-filter"></i> Filters
                    </button>

                    <div class="collapse collapse-filters" id="collapseFilters">
                        <form action="{{ route('catalog') }}" method="GET">

                            @php $count = 0 @endphp

                            @foreach($properties as $property)

                                <div class="filter-block">
                                    <h5 class="section-title"><span>{{ $property->name }}</span></h5>
                                    @foreach($property->propertyOptions as $option)
                                        <div class="form-check d-flex justify-content-between">
                                            <div>
                                                <input class="form-check-input" type="checkbox" name="{{$property->code}}[]" value="{{$option->name}}" id={{$option->id}}
                                                @if(isset($_GET[$property->code])) @if(in_array($option->name, $_GET[$property->code])) checked @endif @endif
                                                >
                                                <label class="form-check-label" for="{{$option->id}}">
                                                    {{$option->name}}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @php $count ++ @endphp
                            @endforeach
                                <button class="btn-warning">Фильтровать</button>
                        </form>

                    </div>


                </div>
            </div>

            <div class="col-lg-9 col-md-8">
                <div class="row mb-3">
                    <div class="col-12">
                        <h1 class="section-title h3"><span>Каталог товаров</span></h1>
                    </div>
                </div>

                <hr>

                <div class="row">
                    @foreach($products as $product)
                        <div class="col-lg-3 col-sm-6 mb-3">
                            <div class="product-card">
                                <div class="product-thumb">
                                    <a href="{{ route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code, $product->id]) }}"><img src="{{ Storage::url($product->getImages()[0]) }}" alt=""></a>
                                </div>
                                <div class="product-details">
                                    <h4>
                                        <a href="{{ route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code, $product->id]) }}">{{ $product->name }}</a>
                                    </h4>
                                    <p class="product-excerpt">{{ $product->description }}</p>
                                    <div class="product-bottom-details d-flex justify-content-between">
                                        <div class="product-price">
                                            {{ $product->price }} BYN/m2
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                {{ $products->withQueryString()->links() }}
            </div>
        </div>
    </div>

@endsection

