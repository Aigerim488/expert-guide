@extends('layouts.app')

@section('title', 'Риелторы')

@section('content')
<h1 class="text-3xl font-bold mb-6 text-center">Список риелторов</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($realtors as $r)
        <div class="p-4 border rounded shadow-sm hover:shadow-md">
            <h3 class="font-bold">{{ $r['name'] }}</h3>
            <p class="text-gray-600">{{ $r['phone'] }}</p>
            <p class="text-sm text-blue-700">{{ $r['agency'] }}</p>
        </div>
    @endforeach
</div>
@endsection

