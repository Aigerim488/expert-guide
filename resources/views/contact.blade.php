@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Обратная связь</h2>

    @if(session('success'))
        <div class="text-green-600 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="text-red-600 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contact.send') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Сообщение</label>
            <textarea name="message" class="w-full border rounded p-2" rows="4" placeholder="Введите текст сообщения"></textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Контактный e-mail</label>
            <input type="email" name="email" class="w-full border rounded p-2" placeholder="Введите email">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Отправить
        </button>
    </form>
</div>
@endsection
