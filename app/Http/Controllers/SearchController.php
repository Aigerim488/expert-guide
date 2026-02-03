<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;

class SearchController extends Controller
{
    public function search(Request $r)
    {
        $query = Listing::query()->where('published', true);

        if ($r->filled('q')) {
            $query->where(function($q) use ($r) {
                $q->where('title','like','%'.$r->q.'%')
                  ->orWhere('description','like','%'.$r->q.'%')
                  ->orWhere('city','like','%'.$r->q.'%');
            });
        }

        if ($r->filled('deal')) { $query->where('deal', $r->deal); }
        if ($r->filled('type')) { $query->where('type', $r->type); }

        $listings = $query->orderBy('created_at','desc')->paginate(12)->withQueryString();

        return view('search.results', compact('listings'));
    }
}
