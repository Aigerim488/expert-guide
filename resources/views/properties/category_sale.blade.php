@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold mb-8">{{ ucfirst($category) }}</h1>

    <!-- Сетка карточек -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        <!-- 8 примеров объектов (заполнить реальными данными позже) -->
        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
        <img src="{{ asset('properties/Kv1.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-2">
            <h2 class="font-semibold text-lg mb-1">2-комн., квартира, 64 м²</h2>
            <p class="text-gray-600">Бишкек, ул. Киевская 163</p>
            <p class="text-gray-800 font-bold mt-1">74 500 $</p>
            <p class="text-gray-500 text-sm">Этаж: 6 из 10</p>
            <a href="{{ route('properties.show', 1) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
             <img src="{{ asset('properties/Kv2.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">1-комн., квартира, 42 м²</h2>
            <p class="text-gray-600">Бишкек, мкрн. Джал 36/3</p>
            <p class="text-gray-800 font-bold mt-1">48 000 $</p>
            <p class="text-gray-500 text-sm">Этаж: 4 из 9</p>
            <a href="{{ route('properties.show', 2) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
             <img src="{{ asset('properties/Kv3.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">3-комн., квартира, 89 м²</h2>
            <p class="text-gray-600">Бишкек, ул. Ибраимова 22</p>
            <p class="text-gray-800 font-bold mt-1">110 000 $</p>
            <p class="text-gray-500 text-sm">Этаж: 8 из 12</p>
            <a href="{{ route('properties.show', 3) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
            <img src="{{ asset('properties/Kv4.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">Дом, 4-комн., 100 м2, 5 соток</h2>
            <p class="text-gray-600">Бишкек, Ак-Орго ж/м, Садыкова</p>
            <p class="text-gray-800 font-bold mt-1">95 000 $</p>
            <p class="text-gray-500 text-sm">Комнат: 4 </p>
            <a href="{{ route('properties.show', 4) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
             <img src="{{ asset('properties/Kv5.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">Дом, 2-комн., 70 м2</h2>
            <p class="text-gray-600"> Бишкек, Кара-Жыгач ж/м, Багыш</p>
            <p class="text-gray-800 font-bold mt-1">55 000 $</p>
            <p class="text-gray-500 text-sm">Комнат: 2</p>
            <a href="{{ route('properties.show', 5) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
             <img src="{{ asset('properties/Kv6.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">2-комн., квартира, 60 м²</h2>
            <p class="text-gray-600">Бишкек, ул. Панфилова 56</p>
            <p class="text-gray-800 font-bold mt-1">60 000 $ / мес</p>
            <p class="text-gray-500 text-sm">Этаж: 4 из 9</p>
            <a href="{{ route('properties.show', 6) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
             <img src="{{ asset('properties/Kv7.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">Дом, 6 соток, 140 м²</h2>
            <p class="text-gray-600">с. Лебединовка ул. Чапаева 36</p>
            <p class="text-gray-800 font-bold mt-1">80 000 $</p>
            <p class="text-gray-500 text-sm">Комнат: 5</p>
            <a href="{{ route('properties.show', 7) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
              <img src="{{ asset('properties/Kv8.jpg') }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">Дом, 5-комн., 170 м2</h2>
            <p class="text-gray-600">Бишкек, с. Селекционное, Кут</p>
            <p class="text-gray-800 font-bold mt-1">220 000 $</p>
            <p class="text-gray-500 text-sm">Комнат: 6 комнат</p>
            <a href="{{ route('properties.show', 8) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее →
            </a>
        </div>

    </div>

    <!-- Динамические объявления из базы -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mt-8">
        @forelse($properties as $property)
        <div class="border rounded-xl shadow hover:shadow-lg transition p-4 bg-white">
            <img src="{{ $property->mainImageUrl }}" alt="{{ $property->title }}" class="w-full h-40 object-cover rounded-lg mb-3">
            <h2 class="font-semibold text-lg mb-1">{{ $property->title }}</h2>
            <p class="text-gray-600">{{ $property->location ?? '-' }}</p>
            <p class="text-gray-800 font-bold mt-1">{{ $property->price }} $</p>
            <p class="text-gray-500 text-sm">Этаж: {{ $property->floor ?? '-' }}</p>
            <a href="{{ route('properties.show', $property->id) }}" class="mt-2 inline-block text-blue-600 font-semibold hover:underline">
                Подробнее 
            </a>
        </div>
        @empty
         
        @endforelse
    </div>

    <!-- Пагинация -->
    <div class="mt-8">
        {{ $properties->links() }}
    </div>
</div>
@endsection
