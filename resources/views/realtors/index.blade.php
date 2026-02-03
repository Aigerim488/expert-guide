@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8">Наши риелторы</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($realtors as $realtor)
        <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center text-center">
            <!-- Аватар -->
            <img src="{{ $realtor->avatar ? asset('storage/realtors/' . $realtor->avatar) : asset('images/no-avatar.png') }}" 
                 alt="{{ $realtor->name }}" 
                 class="rounded-full w-24 h-24 object-cover mb-4">

            <!-- Имя -->
            <h3 class="font-bold text-lg mb-1">{{ $realtor->name }}</h3>

            <!-- Компания -->
            @if($realtor->agency)
                <p class="text-gray-500 text-sm mb-2">{{ $realtor->agency }}</p>
            @endif

            <!-- Телефон -->
            @if($realtor->phone)
                <p class="text-gray-600 text-sm mb-2">{{ $realtor->phone }}</p>
            @endif

            <!-- Email -->
            @if($realtor->email)
                <p class="text-blue-600 text-sm underline">{{ $realtor->email }}</p>
            @endif

            <!-- Кнопка подробнее -->
            <a href="{{ route('realtors.show', $realtor->id) }}" 
               class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
               Подробнее
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
