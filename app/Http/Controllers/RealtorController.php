<?php

namespace App\Http\Controllers;

use App\Models\Realtor;
use Illuminate\Http\Request;

class RealtorController extends Controller
{
    // Показать всех риелторов
    public function index()
    {
        $realtors = Realtor::all(); // получаем всех
        return view('realtors.index', compact('realtors'));
    }

    // Показать одного риелтора
    public function show($id)
    {
        $realtor = Realtor::findOrFail($id);
        return view('realtors.show', compact('realtor'));
    }

    // Пример "агентства" — фильтруем по названию компании (если нужно)
    public function agencies()
    {
        $realtors = Realtor::whereNotNull('agency')->get();
        return view('realtors.index', compact('realtors'));
    }

    // Застройщики (ОТДЕЛЬНЫЙ VIEW)
    public function builders()
{
    $realtors = Realtor::all(); // или фильтр по застройщикам
    return view('realtors.builders', compact('realtors'));
}


}
