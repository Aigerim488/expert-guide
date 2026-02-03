@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Вход
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Войдите в свой аккаунт
            </p>
        </div>

        <form class="mt-8 space-y-6" method="POST" action="{{ route('member.login.submit') }}">
            @csrf

            <div class="rounded-md shadow-sm space-y-4">
                <div>
                    <input id="email" name="email" type="email" required
                        class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                        placeholder="Email">
                </div>

                <div>
                    <input id="password" name="password" type="password" required
                        class="appearance-none rounded-lg relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm"
                        placeholder="Пароль">
                </div>
            </div>

            <div>
                <button type="submit"
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                    Войти
                </button>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Нет аккаунта?
                    <a href="{{ route('member.register') }}" class="font-medium text-blue-600 hover:text-blue-500">
                        Зарегистрироваться
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection