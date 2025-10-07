@extends('layouts.main')

@section('content')
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <h1 class="card-header">Авторизация</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <br>
        <!-- Email Address -->
        <div class="input-group row">
            <label for="email" class="col-sm-2 col-form-label">Email: </label>
            <div class="col-sm-6">
                @include('admin.layouts.error', ['fieldName' => 'email'])
                <input type="text" class="form-control" name="email" id="email"
                       value="@isset($user){{ $user->email }}@endisset">
            </div>
        </div>
        <br>

        <div class="input-group row">
            <label for="password" class="col-sm-2 col-form-label">Password: </label>
            <div class="col-sm-6">
                @include('admin.layouts.error', ['fieldName' => 'password'])
                <input type="password" class="form-control" name="password" id="password" value="">
            </div>
        </div>
        <br>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="btn btn-primary">
                    Войти
            </button>
        </div>
    </form>
@endsection
