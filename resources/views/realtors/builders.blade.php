@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold mb-6">Застройщики</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @foreach($builders as $builder)
            <div class="border rounded-lg p-4 text-center shadow hover:shadow-lg transition">

                @if($builder->logo)
                    <img
                        src="{{ asset('storage/builders/' . $builder->logo) }}"
                        alt="{{ $builder->name }}"
                        class="w-46 h-32 mx-auto object-cover rounded-lg mb-3"
                    >
                @else
                    <div class="w-60 h-36 mx-auto bg-gray-200 flex items-center justify-center mb-3">
                        Нет фото
                    </div>
                @endif

                {{-- Название --}}
                <h3 class="font-semibold text-lg mb-2">
                    {{ $builder->name }}
                </h3>

                {{-- Телефон --}}
                @if($builder->phone)
                    <p class="text-sm text-gray-700">
                         {{ $builder->phone }}
                    </p>
                @endif

                {{-- Почта --}}
                @if($builder->email)
                    <p class="text-sm text-gray-700 mb-3">
                         {{ $builder->email }}
                    </p>
                @endif

                @if($builder->address)
    <p class="text-sm text-gray-500 mt-1">
         {{ $builder->address }}
    </p>
@endif


                {{-- Подробнее --}}
                <a href="{{ route('builders.show', $builder->id) }}"
                   class="block text-center text-blue-600 hover:underline">
                    Подробнее 
                </a>

            </div>
        @endforeach
    </div>
</div>
@endsection
