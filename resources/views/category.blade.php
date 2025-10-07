@extends('layouts.main')

@section('title', $category->meta_title ?? $category->name)
@section('meta_description', $category->meta_description ?? $category->name)
@section('meta_keywords', $category->meta_keywords ?? $category->name)

@section('content')

    <div class="container-fluid mt-3">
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
                        <li><span>{{ $category->name }}</span></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="row mb-3">
                    <div class="col-12">
                        <h1 class="section-title h3"><span>{{ $category->name }}</span></h1>
                    </div>
                </div>
        </div>
        @if($category->children->count())
            <div class="row justify-content-center">

                @foreach($category->children as $children)
                    <div class="col-sm-2 category_children">
                        <a href="{{ route('category', $children->code) }}">{{ $children->name }}</a>
                    </div>
                @endforeach


            </div>
        @endif

    @livewire('categories', ['category' => $category])

    </div>
@endsection

