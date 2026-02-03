<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MemberAuthController extends Controller
{
    // Показ формы регистрации
    public function showRegister() {
        return view('auth.register');
    }

    // Регистрация
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:members,email',
            'password' => 'required|confirmed|min:6',
        ]);

        $member = Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('member')->login($member); 
        return redirect()->route('member.dashboard');
    }

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('member')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('member.dashboard'));
        }

        return back()->withErrors(['email' => 'Неверный email или пароль']);
    }

    public function logout(Request $request) {
        Auth::guard('member')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('member.login');
    }

    public function dashboard() {
        $member = Auth::guard('member')->user();
        return view('auth.member-dashboard', compact('member'));
    }
}
