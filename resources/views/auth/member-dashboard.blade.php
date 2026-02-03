@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded shadow flex gap-6">
    <!-- Левая колонка — данные пользователя -->
    <div class="w-1/3 border-r pr-4">
        <h2 class="text-xl font-bold mb-2">{{ $member->name }}</h2>
        <p><strong>Email:</strong> {{ $member->email }}</p>
        <p><strong>Дата регистрации:</strong> {{ $member->created_at->format('d.m.Y') }}</p>
        <form method="POST" action="{{ route('member.logout') }}">
            @csrf
            <button type="submit" class="mt-4 bg-red-500 text-white px-4 py-2 rounded">Выйти</button>
        </form>
    </div>

    <!-- Правая колонка — объявления -->
    <div class="w-2/3 pl-4">
        <h3 class="text-lg font-bold mb-2">Мои объявления</h3>
        <p>Активные: {{ $member->properties->where('active', true)->count() }}</p>
        <p>Неактивные: {{ $member->properties->where('active', false)->count() }}</p>

        @if ($member->properties->isEmpty())
            <p class="mt-4">Вы еще не добавили ни одного объявления.</p>
        @else
            <ul class="mt-4 space-y-2">
                @foreach ($member->properties as $property)
                    <li class="border p-2 rounded">
                        <strong>{{ $property->title }}</strong> - 
                        {{ $property->active ? 'Активное' : 'Неактивное' }}
                        <p>{{ $property->description }}</p>
                    </li>
                @endforeach
            </ul>
        @endif

      <a href="{{ route('properties.create') }}" class="mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">

            Добавить объявление
        </a>
    </div>
</div>
@endsection
