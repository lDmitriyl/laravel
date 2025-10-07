<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-shop :: Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('assets/bootstrap-5.3.3-dist/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('assets/css/main.css')}}">
    <link rel="stylesheet" href="{{ url('assets/chosen/chosen.min.css')}}">
    <link rel="shortcut icon" href="{{ url('assets/favicon.ico')}}" type="image/x-icon">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

<div class="wrapper">

    <div class="header-bottom sticky-top" id="header-nav">
        <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-expanded="false"
                        aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">На сайт</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('categories.index') }}">Категории</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('skus.index') }}">Товарное предложение</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('works.index') }}">Наши услуги</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('galleryWorks.index') }}">Фото работ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('properties.index') }}">Свойства</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders') }}">Заказы</a>
                    </li>
                </ul>
            </div>


        </nav>
    </div>
    <!-- ./header-bottom -->


    <main class="main">

        <div class="container">

            @if(session('success'))
                <div class="alert alert-success">
                    {{session('success')}}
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

{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>--}}
<script src="{{ url('assets/js/jquery3.7.1.min.js')}}"></script>
<script src="{{ url('assets/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js')}}"></script>
{{--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>--}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.8/umd/popper.min.js"></script>
<script src="{{ url('assets/chosen/chosen.jquery.min.js')}}"></script>
<script src="{{ url('assets/js/images.js')}}"></script>


<script>
    $(document).ready(function(){
        $('.js-chosen').chosen({
            width: '100%',
            no_results_text: 'Совпадений не найдено',
            placeholder_text_single: 'Выберите свойство'
        });
    });
</script>

</body>

</html>
