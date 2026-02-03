@extends('layouts.app')

@section('content')

<div class="container mx-auto mt-8">
    <h1 class="text-3xl font-bold mb-6">Недвижимость</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($properties as $property)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <a href="{{ route('properties.show', $property->id) }}">
                    @if($property->main_image)
                        <img src="{{ asset($property->main_image) }}" alt="{{ $property->title }}" class="w-full h-48 object-cover">
                    @else
                        <img src="{{ asset('properties/placeholder.jpg') }}" alt="Нет изображения" class="w-full h-48 object-cover">
                    @endif
                </a>

                <div class="p-4 space-y-2">
                    <h2 class="font-semibold text-lg">{{ $property->title }}</h2>
                    <p class="text-gray-600">{{ $property->city }}, {{ $property->address }}</p>
                    <p class="font-bold text-green-600">{{ number_format($property->price, 0, '.', ' ') }} $</p>

                    <div class="text-sm text-gray-700 space-y-1 mt-2">
                        <p><strong>Комнат:</strong> {{ $property->rooms ?? '—' }}</p>
                        <p><strong>Площадь:</strong> {{ $property->area ?? '—' }} м²</p>
                        <p><strong>Этаж:</strong> {{ $property->floor ?? '—' }} / {{ $property->total_floors ?? '—' }}</p>
                    </div>

                    <a href="{{ route('properties.show', $property->id) }}" class="block mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg text-center hover:bg-blue-700 transition">
    Подробнее
</a>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
