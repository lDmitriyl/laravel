<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')">
    <meta name="keywords" content="@yield('meta_keywords')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
{{--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">--}}
    <link rel="stylesheet" href="{{ url('assets/bootstrap-5.3.3-dist/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('assets/owlcarousel/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{ url('assets/owlcarousel/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{ url('assets/css/main.css')}}">
    <link rel="shortcut icon" href="{{ url('assets/favicon.ico')}}" type="image/x-icon">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

<div class="wrapper">

    <header class="header">
        <!-- ./header-top -->

        <div class="header-middle bg-white py-2">
            <div class="container-fluid">
                <div class="row align-items-center">

                    <div class="col-sm-3">
                        <a href="{{ route('home') }}" class="header-logo h1"><img src="{{ asset('assets/img/logo/logo.png') }}" alt="logo" width="350px" height="50px"></a>
                    </div>
                    <div class="col-sm-6 d-flex align-items-center justify-content-around">
                        <div>
                        <img src="{{ asset('assets/img/a1.png') }}" alt="" width="40px" height="40px">
                        <a href="tel:+375291264804">+375-29-126-48-04</a>
                        </div>
                        <img src="{{ asset('assets/img/logo/exp.png') }}" alt="exp" class="logo-exp">
                    </div>

                    <div class="col-sm-3 mt-2 mt-md-0">
                        <form action="">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" id="search" placeholder="Поиск"
                                       aria-label="Searching..." aria-describedby="button-search">
                            </div>
                        </form>
                        <div id="search_list" class="search-output"></div>
                    </div>

                </div>
            </div>

        </div>
        <!-- ./header-middle -->
    </header>

    <div class="header-bottom sticky-top" id="header-nav">
        <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-expanded="false"
                        aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-start" id="offcanvasNavbar" tabindex="-1"
                     aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Catalog</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="{{ route('home') }}">На сайт</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('ourWorks') }}">Фото наших работ</a>
                            </li>
                            <li class="nav-item dropdown res">
                                <a class="nav-link dropdown-toggle" href="{{ route('services') }}" role="button"
                                   data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                    Услуги
                                </a>
                                @include('layouts.services_menu')
                            </li>
                            <li class="nav-item dropdown res">
                                <a class="nav-link dropdown-toggle" href="{{ route('catalog') }}" role="button"
                                   data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                    Каталог
                                </a>
                                @include('layouts.categories_menu')
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.index') }}">ADMIN</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div>

                    <div class="header-top-account d-flex justify-content-end">
                        <div class="btn-group me-2">
                            <div class="dropdown">
                                <button class="btn btn-sm dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    @auth
                                        {{ auth()->user()->name }}
                                    @endauth
                                    @guest
                                        Account
                                    @endguest
                                </button>
                                @guest
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('register') }}">Регистрация</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('login') }}">Войти</a>
                                    </li>
                                </ul>
                                @endguest
                                @auth
                                    <ul class="dropdown-menu">
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button class="dropdown-item" href="{{ route('logout') }}">Выйти</button>
                                            </form>
                                        </li>
                                    </ul>
                                @endauth
                            </div>
                        </div>

                    <button class="btn p-1" id="cart-open" type="button" data-bs-toggle="offcanvas2"
                            data-bs-target="#offcanvasCart" aria-controls="offcanvasCart">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span class="badge text-bg-warning cart-badge bg-warning rounded-circle">@if(session('order')) {{ session('order')->products->count() }} @else 0 @endif</span>
                    </button>
                </div>

            </div>
        </nav>
    </div>
    <!-- ./header-bottom -->

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart" aria-labelledby="offcanvasCartLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasCartLabel">Cart</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            @if(session('order'))
            <div class="table-responsive">
                <table class="table offcanvasCart-table">
                    <tbody>
                        @foreach(session('order')->products as $product)
                            <tr>
                                <td class="product-img-td"><a href="#"><img src="{{ Storage::url($product->getImages()[0]) }}" alt=""></a>
                                </td>
                                <td><a href="#">{{ $product->name }}</a></td>
                                <td>{{ $product->price }} RUB</td>
                                <td>x{{ $product->countInOrder }}</td>
                                <td class="delete-product-cart-leftBar">
                                    <input class="cart-product" type="hidden" name="product" value="{{ $product->id }}">

                                    <button class="btn btn-danger delete-cart"><i class="fa-regular fa-circle-xmark"></i>
                                    </button>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="4" class="text-end">Total:</td>
                        <td>{{ session('order')->getFullSum() }} RUB</td>
                    </tr>
                    </tfoot>
                </table>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('cart') }}" class="btn btn-outline-warning">Cart</a>
                <a href="{{ route('checkout') }}" class="btn btn-outline-secondary">Checkout</a>
            </div>
            @else
                Корзина пуста
            @endif
        </div>
    </div>

    <main class="main">

        <div class="container">

            @if(session('success'))
                <div class="alert alert-success">
                    {{session('success')}}
                </div>
            @endif

                @if(session('warning'))
                    <div class="alert alert-success">
                        {{session('warning')}}
                    </div>
                @endif

            @yield('content')

        </div>
    </main>

    <footer class="footer mt-5" id="footer">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-3 col-6">
                    <h4>Реквизиты</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">ИП Анфилец Роман Владимирович.</li>
                        <li class="mb-2">г. Ивацевичи ул. М. Танка 11а-9.</li>
                        <li class="mb-2">УНП 291535243.</li>
                    </ul>
                </div>

                <div class="col-md-3 col-6">
                    <h4>Навигация</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#works">Услуги</a></li>
                        <li class="mb-2"><a href="#galleryWorks">Фото работ</a></li>
                        <li class="mb-2"><a href="#advantages">Преимущества</a></li>
                        <li><a href="#products">Рекомендуемые товары</a></li>
                    </ul>
                </div>

                <div class="col-md-3 col-6">
                    <h4>Контакты</h4>
                    <ul class="list-unstyled">
                        <li><a href="tel:+375291264804">+375-29-126-48-04</a></li>
                    </ul>
                </div>

                <div class="col-md-3 col-6">
                    <h4>Соц сети</h4>
                    <ul class="footer-icons">
                        <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</div>

<button id="top">
    <i class="fa-solid fa-angles-up"></i>
</button>


<div id="x">
    <div>
        <img src="{{ asset('assets/img/a1.png') }}" alt="" width="30px" height="30px">
        <a href="tel:+375291264804">+375-29-126-48-04</a>
    </div>

</div>

<div class="x-message" id="x-message">
    <div class="x-social" id="x-social">
        <div class="d-flex x-telegram">
            <a id="viber_numb" href="viber://chat?number=+80291264804" class="d-flex">
                <img src="{{ asset('assets/img/viber.png') }}" alt="" width="40px" class="mx-2">
                <p class="mb-0 pt-1">Viber</p>
            </a>
        </div>
        <div class="d-flex x-telegram">
            <a href="https://t.me/STELIMPOL" class="d-flex">
                <img src="{{ asset('assets/img/telega1.png') }}" alt="" width="60px">
                <p class="mb-0 pt-1">Telegram</p>
            </a>
        </div>
    </div>
    <button class="btn btn-x" id="button-x">отправить нам сообщение</button>
</div>




{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>--}}
<script src="{{ url('assets/js/jquery3.7.1.min.js')}}"></script>
<script src="{{ url('assets/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js')}}"></script>
{{--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>--}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<script src="{{ url('assets/owlcarousel/owl.carousel.min.js')}}"></script>
<script src="{{ url('assets/js/main.js')}}"></script>
<script src="{{ url('assets/js/images.js')}}"></script>
<script src="{{ url('assets/js/ajax.js')}}"></script>

<script>

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function(){
        $('#search').on('keyup',function(){
            let query= $(this).val();

            $.ajax({
                url:"{{ route('search') }}",
                type:"GET",
                data:{
                    search:query
                },
                success:function(data){
                    $('#search_list').html(data);
                }
            });
        });

        $("[data-fancybox]").fancybox({});
    });
</script>
</body>

</html>
