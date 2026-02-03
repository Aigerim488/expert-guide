<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Realtor;
use App\Models\ListingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
public function index(Request $request)
{
    // Простой запрос БЕЗ отношений
    $query = Property::where('published', 1);
    
    // Фильтры...
    if ($request->filled('deal')) {
        $query->where('deal', $request->deal);
    }
    
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }
    
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }
    
    // Используйте distinct для устранения дубликатов
    $properties = $query->select('properties.*')
        ->distinct()
        ->orderBy('created_at', 'desc')
        ->paginate(12);
    
    // Позже загрузим изображения отдельно
    $properties->load('images');
    
    return view('properties.index', compact('properties'));
}


   public function show($id)
{
    // Явно находим property по ID
    $property = Property::find($id);
    
    if (!$property) {
        abort(404, 'Объект недвижимости не найден');
    }
    
    // Отладочная информация
    \Log::info("Loading property ID: " . $id . ", Title: " . $property->title);
    
    return view('properties.show', compact('property'));
}

    // app/Http/Controllers/PropertyController.php

public function create()
{
    $realtors = \App\Models\Realtor::orderBy('name')->get();
    return view('properties.create', compact('realtors'));
}




public function store(Request $request)
{
    // 1. Простая валидация
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'type' => 'required|string|max:50',
        'deal' => 'required|string|max:50',
        'city' => 'required|string|max:100',
        'address' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
    ]);

    // 2. Собираем данные
    $data = [
        'title' => $request->title,
        'type' => $request->type,
        'deal' => $request->deal,
        'city' => $request->city,
        'address' => $request->address,
        'price' => $request->price,
        'rooms' => $request->rooms ? (int)$request->rooms : null,
        'floor' => $request->floor ? (int)$request->floor : null,
        'total_floors' => $request->total_floors ? (int)$request->total_floors : null,
        'area' => $request->area ? (float)$request->area : null,
        'living_area' => $request->living_area ? (float)$request->living_area : null,
        'kitchen_area' => $request->kitchen_area ? (float)$request->kitchen_area : null,
        'description' => $request->description ?: null,
        'published' => $request->has('published') ? 1 : 0,
        'realtor_id' => 1, // По умолчанию первый риелтор
    ];

    // 3. Главное фото
    if ($request->hasFile('main_image')) {
        $path = $request->file('main_image')->store('properties', 'public');
        $data['main_image'] = $path;
    }

    // 4. Создаем запись
    try {
        $property = Property::create($data);

        // 5. Дополнительные фото
     if ($request->hasFile('images')) {
    foreach ($request->file('images') as $i => $file) {
        $path = $file->store('properties', 'public');
        $property->images()->create([
            'path' => $path,
            'is_main' => false,
            'sort_order' => $i,
            'listing_id' => $property->id, // ДОБАВЬТЕ ЭТУ СТРОЧКУ
        ]);
    }
}

        // 6. УСПЕШНЫЙ РЕДИРЕКТ
        return redirect()->route('properties.show', $property->id)
            ->with('success', '✅ Объявление успешно создано!');

    } catch (\Exception $e) {
        // 7. Ошибка - возвращаем с сообщением
        return back()
            ->with('error', '❌ Ошибка: ' . $e->getMessage())
            ->withInput();
    }
}




    public function edit(Property $property)
    {
        $realtors = Realtor::orderBy('name')->get();
        return view('admin.properties.edit', compact('property', 'realtors'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => ['nullable','string','max:50'],
            'deal' => ['nullable','string','max:50'],
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'rooms' => 'nullable|integer',
            'area' => 'nullable|integer',
            'realtor_id' => 'nullable|exists:realtors,id',
            'published' => 'sometimes|boolean',
            'images.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $property->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('properties', 'public');
                $property->images()->create([
                    'path' => $path,
                    'is_main' => false,
                ]);
            }
        }

        return redirect()->route('properties.show', $property)->with('success', 'Объявление обновлено');
    }

    public function destroy(Property $property)
    {
        foreach ($property->images as $img) {
            if (Storage::disk('public')->exists($img->path)) {
                Storage::disk('public')->delete($img->path);
            }
        }

        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Объявление удалено');
    }


    // ==========================
    //   ПОДКАТЕГОРИИ ПРОДАЖИ
    // ==========================
    public function categorySale($category)
    {

    // Сопоставление категорий с фильтрами
    $map = [
        'kvartiry'       => ['type' => 'Квартира'],
        'novostroyki'    => ['new_building' => true],
        'vtorichka'      => ['secondary' => true],
        'komnaty'        => ['type' => 'Комната'],
        'doma-uchastki'  => ['type' => 'Дом'],
        'doma-kottedzhi' => ['type' => 'Коттедж'],
        'uchastki'       => ['type' => 'Участок'],
        'kommercheskaya' => ['type' => 'Коммерческая'],
        'ofisy'          => ['type' => 'Офис'],
        'sklady'         => ['type' => 'Склад'],
        'doma'         => ['type' => 'Дома'],
           'kovorking'               => ['type' => 'Коворкинг'],
    'zhilye-kompleksy'        => ['type' => 'Жилые комплексы'],
    'zastroishchiki'          => ['type' => 'Застройщики'],
    'taunhausy'               => ['type' => 'Таунхаусы'],
    'torgovye-pomescheniya'   => ['type' => 'Торговые помещения'],
    'proizvodstvennye'        => ['type' => 'Производственные'],
    'gotovy-biznes'           => ['type' => 'Готовый Бизнес'],
    'agentstva'               => ['type' => 'Агентства'],
    'chastnye-rieltory'       => ['type' => 'Частные риелторы'],

    ];

    if (!isset($map[$category])) {
        abort(404);
    }

    $filter = $map[$category];

    $query = Property::where('deal', 'Продажа');

    // Применяем фильтр, только если поле реально есть в таблице
    foreach ($filter as $field => $value) {
        if (\Schema::hasColumn('properties', $field)) {
            $query->where($field, $value);
        }
    }

    $properties = $query->paginate(8);

    return view('properties.category_sale', compact('properties', 'category'));
}


}
