<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; 
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RealtorController;
 use App\Http\Controllers\BuilderController;
 use App\Http\Controllers\MemberAuthController;
 use App\Http\Controllers\MemberPropertyController;
 use App\Http\Controllers\ContactController;



// Главная
Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/properties/create', [PropertyController::class, 'create'])
    ->name('properties.create');

Route::post('/blog/public/properties', [PropertyController::class, 'store'])->name('properties.store');
Route::post('/properties', [PropertyController::class, 'store']); // оставьте тоже

// Недвижимость
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');

Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
// Используйте /find как основной маршрут поиска
Route::get('/find', [PropertyController::class, 'index'])->name('properties.index');

// Или если хотите сохранить /properties для других целей, создайте новый маршрут
Route::get('/search', [PropertyController::class, 'index'])->name('properties.search');
// Фильтрация недвижимости (по категориям, если нужно)
Route::get('/sale/{category}', [PropertyController::class, 'categorySale'])
    ->name('properties.sale.category');

// Риелторы — сначала статичные маршруты
Route::get('/realtors', [RealtorController::class, 'index'])->name('realtors.index');
Route::get('/realtors/agencies', [RealtorController::class, 'agencies'])->name('realtors.agencies');
Route::get('/realtors/builders', [RealtorController::class, 'builders'])->name('realtors.builders');

// Динамический маршрут для отдельного риелтора — только числа
Route::get('/realtors/{id}', [RealtorController::class, 'show'])
    ->where('id', '[0-9]+')
    ->name('realtors.show');

// Риелторы
Route::get('/realtors', [RealtorController::class, 'index'])->name('realtors.index');

Route::get('/realtors/builders', [BuilderController::class, 'index'])
    ->name('builders.index');

// один застройщик
Route::get('/realtors/builders/{id}', [BuilderController::class, 'show'])->name('builders.show');



// Форма входа
Route::get('/member-login', [MemberAuthController::class, 'showLogin'])->name('member.login');

// Логин (POST)
Route::post('/member-login', [MemberAuthController::class, 'login'])->name('member.login.submit');

// Форма регистрации
Route::get('/member-register', [MemberAuthController::class, 'showRegister'])->name('member.register');

// Регистрация (POST)
Route::post('/member-register', [MemberAuthController::class, 'register'])->name('member.register.submit');

// Выход
Route::post('/member-logout', [MemberAuthController::class, 'logout'])->name('member.logout');



Route::middleware('auth:member')->group(function () {
    Route::get('/member-dashboard', [MemberAuthController::class, 'dashboard'])
        ->name('member.dashboard');

    Route::get('/member-properties/create', [MemberPropertyController::class, 'create'])
        ->name('member-properties.create');
    Route::post('/member-properties', [MemberPropertyController::class, 'store'])
        ->name('member-properties.store');
});

Route::get('/contact', [ContactController::class, 'show'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'send'])
    ->name('contact.send');
