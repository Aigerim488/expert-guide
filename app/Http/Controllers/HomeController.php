<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Property;

class HomeController extends Controller
{
  public function index()
    {
        // Популярные объекты (например, последние 6 опубликованных)
        $featured = Property::where('published', 1)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        
        return view('home', compact('featured'));
    }
    
}
