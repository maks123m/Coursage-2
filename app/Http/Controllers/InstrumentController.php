<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\MusicInstrument;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    public function index(Request $request)
    {
        $query = MusicInstrument::query();
        $category = null;

        if ($request->filled('search')) {
            $query->where('Name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('Category_ID', $request->category);
            $category = Category::find($request->category);
        }

        $instruments = $query->paginate(6)->withQueryString();
        
        $favoriteInstrumentIds = auth()->check()
            ? Favorite::where('User_ID', auth()->id())->whereNotNull('Instrument_ID')->pluck('Instrument_ID')->toArray()
            : [];

        return view('pages.catalog', compact('instruments', 'category', 'favoriteInstrumentIds'));
    }

    public function show($id)
    {
        $instrument = MusicInstrument::findOrFail($id);
        return view('pages.tool', compact('instrument'));
    }
}
