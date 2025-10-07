@extends('layouts.main')

@section('content')
    <h1 class="card-header">Регистрация</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <br>
        <!-- Name -->
        <div class="input-group row">
            <label for="name" class="col-sm-2 col-form-label">Name: </label>
            <div class="col-sm-6">
                @include('admin.layouts.error', ['fieldName' => 'name'])
                <input type="text" class="form-control" name="name" id="name"
                       value="{{ old('name') }}">
            </div>
        </div>

        <br>
        <!-- Email Address -->
        <div class="input-group row">
            <label for="email" class="col-sm-2 col-form-label">Email: </label>
            <div class="col-sm-6">
                @include('admin.layouts.error', ['fieldName' => 'email'])
                <input type="text" class="form-control" name="email" id="email"
                       value="{{ old('email') }}">
            </div>
        </div>
        <!-- Password -->
        <br>

        <div class="input-group row">
            <label for="password" class="col-sm-2 col-form-label">Password: </label>
            <div class="col-sm-6">
                @include('admin.layouts.error', ['fieldName' => 'password'])
                <input type="password" class="form-control" name="password" id="password" value="">
            </div>
        </div>
        <br>

        <div class="input-group row">
            <label for="password_confirmation" class="col-sm-2 col-form-label">Password_confirmation: </label>
            <div class="col-sm-6">
                @include('admin.layouts.error', ['fieldName' => 'password_confirmation'])
                <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" value="">
            </div>
        </div>
        <br>
        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <button type="submit" class="btn btn-primary ms-3">
                Регистрация
            </button>
        </div>
    </form>
@endsection
