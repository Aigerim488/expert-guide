@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="border rounded-lg p-6 shadow flex flex-col items-center">

        {{-- Логотип застройщика --}}
        <img
            src="{{ asset('storage/builders/' . $builder->logo) }}"
            class="w-64 h-64 object-cover mb-6 rounded-lg"
            alt="{{ $builder->name }}"
        >

        {{-- Название компании --}}
        <h1 class="text-3xl font-bold mb-4 text-center">
            {{ $builder->name }}
        </h1>

        {{-- Телефон --}}
        @if($builder->phone)
            <p class="text-center mb-2">
                <strong>Телефон:</strong> {{ $builder->phone }}
            </p>
        @endif

        {{-- Сайт --}}
        @if($builder->website)
            <p class="text-center mb-4">
                <strong>Сайт:</strong> 
                <a href="{{ $builder->website }}" target="_blank" class="text-blue-600 hover:underline">
                    {{ $builder->website }}
                </a>
            </p>
        @endif

        @if($builder->address)
    <p class="mb-2">
        <strong>Адрес:</strong> {{ $builder->address }}
    </p>
@endif


        {{-- Информация о компании --}}
        @if($builder->about)
            <p class="text-center mb-6">
                {{ $builder->about }}
            </p>
        @endif

        {{-- Кнопка "Назад к списку" --}}
        <a href="{{ route('builders.index') }}"
           class="mt-6 text-blue-600 hover:underline">
            ← Назад к списку
        </a>
    </div>
</div>
@endsection
