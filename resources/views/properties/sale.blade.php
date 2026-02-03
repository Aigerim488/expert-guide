@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1200px;">

    <h2 class="mb-4">Продажа недвижимости</h2>

    <div class="row">
        @foreach ($properties as $item)
        <div class="col-md-3 mb-4">

            <div class="card shadow-sm" style="border-radius: 12px; overflow: hidden;">
                
                {{-- Главное фото --}}
                <div style="position: relative;">
                    <img src="{{ asset('storage/' . $item->main_image) }}" 
                         class="card-img-top" 
                         style="height: 180px; object-fit: cover;">

                    {{-- Сердечко справа --}}
                    <div style="position: absolute; top: 10px; right: 10px;">
                        <button class="btn btn-light rounded-circle shadow">
                            ❤️
                        </button>
                    </div>
                </div>

                {{-- Информация --}}
                <div class="card-body">

                    <h6 style="font-weight: bold;">
                        Продается {{ $item->rooms }}-комн. квартира, {{ $item->area }} м²
                    </h6>

                    <p style="margin: 0; font-size: 18px; font-weight: bold; color: #008000;">
                        {{ number_format($item->price, 0, '.', ' ') }} $
                    </p>

                    <p style="margin: 0; color: #666;">
                        {{ $item->floor }} этаж из {{ $item->total_floors }}
                    </p>

                </div>
            </div>

        </div>
        @endforeach
    </div>

    {{-- Пагинация --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $properties->links() }}
    </div>

</div>
@endsection
