@extends('layouts.app')

@section('title','Главная')

@section('content')
<!-- Поисковая панель с изображением и современным стилем -->
<section class="flex justify-center bg-gray-100 py-10">
  <div class="relative w-full max-w-7xl rounded-[20px] bg-white shadow-md overflow-hidden">
    
    <!-- Фоновое изображение -->
    <img src="https://kg24.news/wp-content/uploads/2025/05/bishkek.jpg" alt="Бишкек" class="w-full h-[420px] object-cover">
    
    <!-- Полупрозрачный слой и контент -->
    <div class="absolute inset-0 bg-black bg-opacity-30 flex flex-col justify-center items-center px-6">
      
      <!-- Заголовок -->
      <h2 class="text-white text-3xl md:text-4xl font-bold mb-6 text-center">
        Найдите недвижимость в Бишкеке
      </h2>
      
    <!-- home.blade.php -->
<form action="{{ route('properties.index') }}" method="GET" id="searchForm">
  <!-- Переключатель: продажа / аренда -->
  <div class="flex justify-center space-x-4 mb-6">
    <button type="button" 
            class="deal-btn px-10 py-2 font-semibold rounded-full shadow transition {{ request('deal') == 'Продажа' ? 'bg-blue-700 text-white' : 'bg-gray-100 bg-opacity-30 text-gray-700' }}"
            data-value="Продажа">
      Продажа
    </button>
    <button type="button" 
            class="deal-btn px-10 py-2 font-semibold rounded-full shadow transition {{ request('deal', 'Продажа') == 'Аренда' ? 'bg-blue-700 text-white' : 'bg-gray-100 bg-opacity-30 text-gray-700' }}"
            data-value="Аренда">
      Аренда
    </button>
    <input type="hidden" name="deal" id="dealInput" value="{{ request('deal', 'Продажа') }}">
  </div>

  <!-- Поиск -->
   <div class="w-full max-w-6xl bg-gray-50 border border-gray-200 rounded-2xl shadow-lg p-4 flex flex-col md:flex-row items-center gap-3">
    <!-- Тип недвижимости -->
    <select name="type" 
            class="w-full md:w-1/4 border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
      <option value="">Все типы</option>
      <option value="Квартира" {{ request('type') == 'Квартира' ? 'selected' : '' }}>Квартира</option>
      <option value="Дом" {{ request('type') == 'Дом' ? 'selected' : '' }}>Дом</option>
      <option value="Участок" {{ request('type') == 'Участок' ? 'selected' : '' }}>Участок</option>
      <option value="Коммерческая" {{ request('type') == 'Коммерческая' ? 'selected' : '' }}>Коммерческая</option>
    </select>
    
    <!-- Район / улица / ЖК -->
    <input
      type="text"
      name="search"
      placeholder="Район, улица или ЖК"
      value="{{ request('search') }}"
          class="w-full md:flex-1 border border-gray-300 rounded-lg py-2 px-3"

    />
    
    <!-- Кнопка поиска -->
    <button
      type="submit"
      class="w-full md:w-auto bg-blue-700 hover:bg-blue-800 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
      Найти
    </button>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('searchForm');
  const dealBtns = document.querySelectorAll('.deal-btn');
  const dealInput = document.getElementById('dealInput');
  
  // Обработка кликов по переключателям
  dealBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      const value = this.dataset.value;
      dealInput.value = value;
      
      // Обновляем стили кнопок
      dealBtns.forEach(b => {
        if (b.dataset.value === value) {
          b.classList.add('bg-blue-700', 'text-white');
          b.classList.remove('bg-gray-100', 'bg-opacity-30', 'text-gray-700');
        } else {
          b.classList.add('bg-gray-100', 'bg-opacity-30', 'text-gray-700');
          b.classList.remove('bg-blue-700', 'text-white');
        }
      });
      
      // Автоматический поиск
      form.submit();
    });
  });
});
</script>
      
    </div>
  </div>
</section>


<section class="container mx-auto px-6 py-10">
  <h2 class="text-3xl font-bold mb-6 text-center">Популярные объекты</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($featured as $p)
      <div class="bg-white rounded-lg shadow overflow-hidden">
<div class="h-48 bg-gray-200 flex items-center justify-center">
    @if($p->images->isNotEmpty() && file_exists(public_path('storage/' . $p->images->first()->path)))
        <img src="{{ asset('storage/' . $p->images->first()->path) }}" 
             class="object-cover h-full w-full">
    @else
        @php
            $propertyId = $p->id;
            $imageBase = 'Kv' . (($propertyId - 1) % 8 + 1);
            $placeholder = 'properties/' . $imageBase . '.jpg';
        @endphp
        @if(file_exists(public_path($placeholder)))
            <img src="{{ asset($placeholder) }}" class="object-cover h-full w-full">
        @else
            <span class="text-gray-500">Фото</span>
        @endif
    @endif
</div>


        <div class="p-4">
          <h3 class="font-bold text-lg">{{ $p->title }}</h3>
          <p class="text-gray-600">{{ $p->city }}, {{ $p->address }}</p>
          <p class="text-blue-700 font-bold mt-2">{{ number_format($p->price,0,'',' ') }} $</p>
          <a href="{{ route('properties.show',$p->id) }}" class="inline-block mt-3 text-sm text-gray-700 hover:underline">Подробнее</a>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endsection
