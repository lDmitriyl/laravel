<ul class="dropdown-menu dropdown-menu-end res1">

@foreach($categories as $key => $category)



        @if($key == 0 && !isset($category->parent))
            <li class="mobile-category">
                <a class="dropdown-item" href="{{ route('catalog') }}">Каталог</a>
            </li>
        @endif


        @if($key == 0 && isset($category->parent))
            <li class="mobile-category">
                <a class="dropdown-item" href="{{ route('category', $category->code) }}">{{ $category->name ?? '' }}</a>
            </li>
        @else


            @if($category->children->count())

                @php

                    $category->children->prepend($category);

                    $category->parent = 1;

                @endphp

                <li class="nav-item dropend">
                    <a class="dropdown-item dropdown-toggle" href="{{ route('category', $category->code) }}"
                       data-bs-toggle="dropdown" data-bs-auto-close="outside">{{ $category->name ?? '' }}</a>

                    @include('layouts.categories_menu', ['categories' => $category->children])

                </li>


            @else
                <li>
                    <a class="dropdown-item" href="{{ route('category', $category->code) }}">{{ $category->name ?? '' }}</a>
                </li>
            @endif

        @endif

@endforeach
</ul>


