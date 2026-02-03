@extends('layouts.app')

@section('title', 'Результаты поиска')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Найденные объекты</h1>

    @if($properties->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $property)
                <div class="bg-white rounded-lg shadow overflow-hidden">

                    {{-- КАРТИНКА как у популярных --}}
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        @if($property->images->isNotEmpty() &&
                            file_exists(public_path('storage/' . $property->images->first()->path)))
                            <img src="{{ asset('storage/' . $property->images->first()->path) }}"
                                 class="object-cover h-full w-full">
                        @else
                            @php
                                $img = 'properties/Kv' . (($property->id - 1) % 8 + 1) . '.jpg';
                            @endphp
                            @if(file_exists(public_path($img)))
                                <img src="{{ asset($img) }}" class="object-cover h-full w-full">
                            @else
                                <span class="text-gray-500">Нет фото</span>
                            @endif
                        @endif
                    </div>

                    <div class="p-4">
                        <h3 class="font-bold text-lg">{{ $property->title }}</h3>
                        <p class="text-gray-600">{{ $property->city }}, {{ $property->address }}</p>

                        <div class="flex justify-between items-center mt-3">
                            <span class="text-blue-700 font-bold">
                                {{ number_format($property->price,0,'',' ') }} $
                            </span>
                            <a href="{{ route('properties.show',$property->id) }}"
                               class="text-blue-600 hover:underline">
                                Подробнее →
                            </a>
                        </div>

                        <div class="text-sm text-gray-500 mt-2">
                            {{ $property->rooms }} комн. • {{ $property->area }} м²
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $properties->links() }}
        </div>
    @else
        <p class="text-center text-gray-500">Ничего не найдено</p>
    @endif
</div>
@endsection
