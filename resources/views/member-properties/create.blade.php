@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Добавить объявление</h2>

    @if(session('success'))
        <div class="text-green-600 mb-4">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('member-properties.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Название" required class="w-full mb-2 p-2 border rounded">
        <textarea name="description" placeholder="Описание" class="w-full mb-2 p-2 border rounded"></textarea>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Добавить</button>
    </form>
</div>
@endsection
