<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MemberProperty;
use Illuminate\Support\Facades\Auth;

class MemberPropertyController extends Controller
{
    public function create()
    {
        // Форма добавления объявления
        return view('member-properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
        ]);

        $member = Auth::guard('member')->user(); // текущий авторизованный участник

        // Добавляем объявление с привязкой к участнику
        $member->properties()->create([
            'title' => $request->title,
            'description' => $request->description,
            'active' => true,
        ]);

        return redirect()->route('member.dashboard')->with('success', 'Объявление добавлено!');
    }
}
