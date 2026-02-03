@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Сообщения -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
            <p class="font-bold">{{ session('success') }}</p>
            @if(session('property_id'))
                <p class="mt-2">
                    <a href="{{ route('properties.show', session('property_id')) }}" 
                       class="text-blue-600 hover:underline">
                        👉 Перейти к объявлению
                    </a>
                </p>
            @endif
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
            <p class="font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Ошибки валидации -->
    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
            <h3 class="font-bold mb-2">❌ Исправьте ошибки:</h3>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h1 class="text-3xl font-bold mb-2 text-gray-800">🏠 Разместить новое объявление</h1>
    <p class="text-gray-600 mb-8">Заполните форму ниже для публикации</p>

    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
        @csrf

        <!-- Основная информация -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Основная информация</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Название -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">
                        Название объекта *
                    </label>
                    <input type="text" name="title" id="title" 
                           value="{{ old('title') }}"
                           placeholder="Например: 2-комнатная квартира в центре"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

                <!-- Тип -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="type">
                        Тип недвижимости *
                    </label>
                    <select name="type" id="type" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">Выберите тип</option>
                        <option value="Квартира" {{ old('type') == 'Квартира' ? 'selected' : '' }}>Квартира</option>
                        <option value="Дом" {{ old('type') == 'Дом' ? 'selected' : '' }}>Дом</option>
                        <option value="Коттедж" {{ old('type') == 'Коттедж' ? 'selected' : '' }}>Коттедж</option>
                        <option value="Участок" {{ old('type') == 'Участок' ? 'selected' : '' }}>Участок</option>
                        <option value="Коммерческая" {{ old('type') == 'Коммерческая' ? 'selected' : '' }}>Коммерческая</option>
                        <option value="Офис" {{ old('type') == 'Офис' ? 'selected' : '' }}>Офис</option>
                    </select>
                </div>

                <!-- Сделка -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="deal">
                        Тип сделки *
                    </label>
                    <select name="deal" id="deal" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">Выберите сделку</option>
                        <option value="Продажа" {{ old('deal') == 'Продажа' ? 'selected' : '' }}>Продажа</option>
                        <option value="Аренда" {{ old('deal') == 'Аренда' ? 'selected' : '' }}>Аренда</option>
                    </select>
                </div>

                <!-- Цена -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="price">
                        Цена ($) *
                    </label>
                    <input type="number" name="price" id="price" 
                           value="{{ old('price') }}"
                           placeholder="Например: 75000"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="0" step="100" required>
                </div>
            </div>
        </div>

        <!-- Локация -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Расположение</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Город -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="city">
                        Город *
                    </label>
                    <input type="text" name="city" id="city" 
                           value="{{ old('city') }}"
                           placeholder="Например: Бишкек"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>

                <!-- Адрес -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="address">
                        Адрес *
                    </label>
                    <input type="text" name="address" id="address" 
                           value="{{ old('address') }}"
                           placeholder="Например: ул. Киевская 123"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                </div>
            </div>
        </div>

        <!-- Характеристики -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Характеристики</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <!-- Комнаты -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="rooms">
                        Комнат
                    </label>
                    <input type="number" name="rooms" id="rooms" 
                           value="{{ old('rooms') }}"
                           placeholder="2"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="1" max="20">
                </div>

                <!-- Этаж -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="floor">
                        Этаж
                    </label>
                    <input type="number" name="floor" id="floor" 
                           value="{{ old('floor') }}"
                           placeholder="5"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="1" max="100">
                </div>

                <!-- Всего этажей -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="total_floors">
                        Этажей в доме
                    </label>
                    <input type="number" name="total_floors" id="total_floors" 
                           value="{{ old('total_floors') }}"
                           placeholder="9"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="1" max="100">
                </div>

                <!-- Общая площадь -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="area">
                        Общая площадь (м²)
                    </label>
                    <input type="number" name="area" id="area" 
                           value="{{ old('area') }}"
                           placeholder="64"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="1" step="0.1">
                </div>

                <!-- Жилая площадь -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="living_area">
                        Жилая площадь (м²)
                    </label>
                    <input type="number" name="living_area" id="living_area" 
                           value="{{ old('living_area') }}"
                           placeholder="45"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="1" step="0.1">
                </div>

                <!-- Площадь кухни -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="kitchen_area">
                        Кухня (м²)
                    </label>
                    <input type="number" name="kitchen_area" id="kitchen_area" 
                           value="{{ old('kitchen_area') }}"
                           placeholder="12"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="1" step="0.1">
                </div>
            </div>
        </div>

        <!-- Описание -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Описание</h2>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                    Подробное описание
                </label>
                <textarea name="description" id="description" 
                          rows="5"
                          placeholder="Опишите объект: расположение, состояние, преимущества, инфраструктуру..."
                          class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>
        </div>

        <!-- Фото -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Фотографии</h2>
            
            <div class="space-y-6">
                <!-- Главное фото -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="main_image">
                        Главное фото *
                    </label>
                    <input type="file" name="main_image" id="main_image" 
                           accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-gray-500 text-sm mt-1">Рекомендуется: JPEG, PNG, не более 5MB</p>
                </div>

                <!-- Дополнительные фото -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="images">
                        Дополнительные фото
                    </label>
                    <input type="file" name="images[]" id="images" 
                           multiple accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-gray-500 text-sm mt-1">Можно выбрать несколько файлов</p>
                </div>
            </div>
        </div>

        <!-- Публикация -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-700 border-b pb-2">Публикация</h2>
            
            <div class="flex items-center">
                <input type="checkbox" name="published" id="published" 
                       value="1" {{ old('published') ? 'checked' : '' }}
                       class="h-5 w-5 text-blue-600 rounded focus:ring-blue-500">
                <label for="published" class="ml-3 text-gray-700 font-medium">
                    Опубликовать сразу
                </label>
            </div>
            <p class="text-gray-500 text-sm mt-1">Если не отметить, объявление будет сохранено как черновик</p>
        </div>

        <!-- Кнопки -->
        <div class="flex justify-between items-center pt-6 border-t">
            <a href="{{ route('home') }}" class="w-64 block px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg shadow-lg hover:bg-gray-700 transition-all duration-300 text-center">
                Назад к списку
            </a>
            
            <button type="submit" 
                    class="px-8 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transition">
                 Разместить объявление
            </button>
        </div>

        <!-- Обязательные поля -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <p class="text-gray-500 text-sm">* — обязательные для заполнения поля</p>
        </div>
    </form>
</div>
@endsection