@extends('layouts.app')
@section('title',$property->title)
@section('content')
<div class="container mx-auto px-6 py-10">
<div class="grid grid-cols-1 gap-8 mt-8">
    <div class="md:col-span-2 bg-white p-4 rounded shadow">
      <div class="h-96 bg-gray-200 flex items-center justify-center">
        @if($property->image)
          <img src="{{ asset('storage/'.$property->image) }}" class="object-cover h-full w-full">
        @else
          <span class="text-gray-500">Фото</span>
        @endif
      </div>
      <h1 class="text-2xl font-bold mt-4">{{ $property->title }}</h1>
      <p class="text-gray-700 mt-2">{{ $property->description }}</p>
    </div>

    <aside class="bg-white p-4 rounded shadow">
      <div class="text-xl font-bold text-blue-700">{{ number_format($property->price,0,'',' ') }} $</div>
      <p class="text-sm text-gray-600">{{ $property->city }}, {{ $property->address }}</p>
      <p class="mt-4"><strong>Риелтор:</strong> {{ $property->realtor->name ?? '—' }}</p>
      <a href="#" class="mt-4 inline-block bg-blue-700 text-white px-4 py-2 rounded">Связаться</a>
    </aside>
  </div>
</div>
@endsection
