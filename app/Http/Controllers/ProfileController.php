<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activeAds = $user->properties()->where('published', true)->count();
        $inactiveAds = $user->properties()->where('published', false)->count();
        $latestAds = $user->properties()->where('published', true)->latest()->take(3)->get();
        
        return view('profile.index', compact('user', 'activeAds', 'inactiveAds', 'latestAds'));
    }
    
    public function ads()
    {
        $user = Auth::user();
        $ads = $user->properties()->latest()->get();
        
        return view('profile.ads', compact('user', 'ads'));
    }
    
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);
        
        $user->update($request->only('name', 'email', 'phone'));
        
        return redirect()->route('profile.index')
            ->with('success', 'Профиль успешно обновлен');
    }
}