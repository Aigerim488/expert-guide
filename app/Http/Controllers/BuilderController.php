<?php

namespace App\Http\Controllers;

use App\Models\Builder;

class BuilderController extends Controller
{
    // список застройщиков
    public function index()
    {
        $builders = Builder::all(); 
        return view('realtors.builders', compact('builders'));
    }

     // один застройщик
  public function show($id)
{
    $builder = Builder::findOrFail($id);
    return view('realtors.builders.show', compact('builder'));
}


}
