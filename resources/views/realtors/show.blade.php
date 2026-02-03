@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    <div class="border rounded-lg p-6 shadow flex flex-col items-center">
        <!-- Фото риелтора -->
        <img 
            src="{{ asset('storage/realtors/' . $realtor->avatar) }}" 
            alt="{{ $realtor->name }}" 
            class="w-60 h-60 object-cover rounded-full mb-6"
        >

        <!-- Информация -->
        <h1 class="text-3xl font-bold mb-4 text-center">{{ $realtor->name }}</h1>
        <p><strong>Агентство:</strong> {{ $realtor->agency ?? 'Не указано' }}</p>
        <p><strong>Телефон:</strong> {{ $realtor->phone ?? '-' }}</p>
        <p><strong>Email:</strong> {{ $realtor->email ?? '-' }}</p>
        <p class="mt-4 text-center"><strong>О себе:</strong></p>
        <p class="text-center">{{ $realtor->about ?? 'Нет описания' }}</p>

        <!-- Кнопка "Назад к списку" снизу -->
        <a href="{{ route('realtors.index') }}" class="mt-6 text-blue-600 hover:underline">← Назад к списку</a>
    </div>

</div>
@endsection
