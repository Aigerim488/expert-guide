@extends('layouts.app')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
    <!-- Слайдер с фотографиями -->
    <div class="lg:col-span-2">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">

        <!-- Главный слайдер -->
        <div class="swiper mySwiper2 w-full h-[500px] rounded-xl overflow-hidden shadow-lg mb-4">
            <div class="swiper-wrapper">
                @if($property->images->isNotEmpty())
                    @foreach($property->images as $img)
                        <div class="swiper-slide">
                            <img src="{{ asset('storage/' . $img->path) }}" class="w-full h-full object-cover rounded-lg">
                        </div>
                    @endforeach
                @else
                    @php
                        // УНИКАЛЬНЫЕ изображения для каждой карточки на основе ID
                        $propertyId = $property->id;
                        // Для карточек 1-8 используем Kv1-Kv8, для остальных - по модулю
                        $imageBase = 'Kv' . (($propertyId - 1) % 8 + 1);
                        $placeholderImages = [
                            $imageBase . '.jpg',
                            $imageBase . '1.jpg',
                            $imageBase . '2.jpg',
                            $imageBase . '3.jpg',
                            $imageBase . '4.jpg',
                            $imageBase . '5.jpg',
                            $imageBase . '6.jpg',
                            $imageBase . '7.jpg',
                        ];
                    @endphp
                    @foreach($placeholderImages as $img)
                        <div class="swiper-slide">
                            @if(file_exists(public_path('properties/' . $img)))
                                <img src="{{ asset('properties/' . $img) }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center rounded-lg">
                                    <span class="text-gray-500">Нет фото: {{ $img }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>

        <!-- Миниатюры -->
        <div class="swiper mySwiperThumb w-full h-24">
            <div class="swiper-wrapper">
                @if($property->images->isNotEmpty())
                    @foreach($property->images as $img)
                        <div class="swiper-slide cursor-pointer h-full">
                            <img src="{{ asset('storage/' . $img->path) }}" class="w-full h-full object-cover rounded-lg border-2 border-gray-200">
                        </div>
                    @endforeach
                @else
                    @foreach($placeholderImages as $img)
                        <div class="swiper-slide cursor-pointer h-full">
                            @if(file_exists(public_path('properties/' . $img)))
                                <img src="{{ asset('properties/' . $img) }}" class="w-full h-full object-cover rounded-lg border-2 border-gray-200">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center rounded-lg border-2 border-gray-200">
                                    <span class="text-gray-500 text-xs">Нет</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Информация о квартире (правая колонка) -->
    <div class="space-y-4">
        <h1 class="text-2xl font-bold">{{ $property->title }}</h1>
        <p class="text-gray-600">{{ $property->city }}, {{ $property->address }}</p>

        <!-- Цена -->
        <div class="text-3xl font-bold text-green-600">
            {{ number_format($property->price, 0, '.', ' ') }} $
            @if($property->deal === 'rent')
                <span class="text-lg text-gray-600">/ в месяц</span>
            @endif
        </div>

        <!-- Характеристики -->
        <div class="bg-gray-100 p-4 rounded-lg space-y-2 mt-2">
            @if($property->area)
                <p><strong>Общая площадь:</strong> {{ $property->area }} м²</p>
            @endif
            
            @if($property->living_area)
                <p><strong>Жилая площадь:</strong> {{ $property->living_area }} м²</p>
            @endif
            
            @if($property->kitchen_area)
                <p><strong>Площадь кухни:</strong> {{ $property->kitchen_area }} м²</p>
            @endif
            
            @if($property->floor)
                <p><strong>Этаж:</strong> {{ $property->floor }} из {{ $property->total_floors ?? '—' }}</p>
            @endif
            
            @if($property->year_built)
                <p><strong>Год постройки:</strong> {{ $property->year_built }}</p>
            @endif
            
            @if($property->housing_type)
                <p><strong>Тип жилья:</strong> {{ $property->housing_type }}</p>
            @endif
            
            @if($property->ceiling_height)
                <p><strong>Высота потолков:</strong> {{ $property->ceiling_height }} м</p>
            @endif
            
            @if($property->bathroom_type)
                <p><strong>Санузел:</strong> {{ $property->bathroom_type }}</p>
            @endif
            
            @if($property->view_from_windows)
                <p><strong>Вид из окон:</strong> {{ $property->view_from_windows }}</p>
            @endif
            
            @if($property->repair_type)
                <p><strong>Ремонт:</strong> {{ $property->repair_type }}</p>
            @endif
            
            <!-- Дополнительные поля из вашей базы -->
            <p><strong>Комнат:</strong> {{ $property->rooms ?? '—' }}</p>
            <p><strong>Тип:</strong> 
                @if($property->type === 'flat') Квартира
                @elseif($property->type === 'house') Дом
                @elseif($property->type === 'office') Офис
                @elseif($property->type === 'studio') Студия
                @else {{ $property->type }}
                @endif
            </p>
            <p><strong>Сделка:</strong> {{ $property->deal === 'sale' ? 'Продажа' : 'Аренда' }}</p>
        </div>

 <!-- Контейнер для кнопок -->
        <div class="flex flex-col items-center mt-6 space-y-4">
            <!-- Кнопки -->
            <button id="showPhone" class="w-64 px-6 py-3 bg-green-600 text-white font-semibold rounded-lg shadow-lg hover:bg-green-700 transition-all duration-300">
                Позвонить
            </button>

            <button id="showEmail" class="w-64 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-lg hover:bg-blue-700 transition-all duration-300">
                Написать
            </button>

            <div class="mt-4 text-center space-y-2">
                <p id="phoneDisplay" class="text-lg text-gray-800 hidden">Телефон: +996700333230</p>
                <p id="emailDisplay" class="text-lg text-gray-800 hidden">Email: info@bishhomes.kg</p>
            </div>

            <a href="{{ route('home') }}" class="w-64 block px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg shadow-lg hover:bg-gray-700 transition-all duration-300 text-center">
                Назад к списку
            </a>
        </div>
    </div>
</div>

<!-- Описание растянуто на всю ширину под фото и информацией -->
<div class="bg-gray-100 p-6 mt-8 rounded-lg w-full">
    <div class="max-w-7xl mx-auto">
        <h2 class="font-semibold text-2xl mb-4">Описание</h2>
        <p class="leading-relaxed whitespace-pre-line text-gray-800">
            {{ $property->description ?? 'Описание отсутствует' }}
        </p>
    </div>
</div>

<script>
    document.getElementById('showPhone').addEventListener('click', function() {
        document.getElementById('phoneDisplay').classList.toggle('hidden');
    });
    document.getElementById('showEmail').addEventListener('click', function() {
        document.getElementById('emailDisplay').classList.toggle('hidden');
    });
</script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
    var swiperThumb = new Swiper(".mySwiperThumb", {
        spaceBetween: 10,
        slidesPerView: 5,
        freeMode: true,
        watchSlidesProgress: true,
    });

    var swiperMain = new Swiper(".mySwiper2", {
        spaceBetween: 10,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        thumbs: {
            swiper: swiperThumb,
        },
    });
</script>

@endsection