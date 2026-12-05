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
        $instrument = MusicInstrument::with(['photo', 'photo2', 'sound', 'sound2', 'category'])->findOrFail($id);



        $similarInstruments = collect();

        if ($instrument->Tag_ID) {
            $similarInstruments = MusicInstrument::with('photo')
                ->where('Tag_ID', $instrument->Tag_ID)
                ->where('Instrument_ID', '!=', $instrument->Instrument_ID)
                ->inRandomOrder()
                ->limit(3)
                ->get();
        }

        if ($similarInstruments->count() < 3 && $instrument->Category_ID) {
            $excludeIds = $similarInstruments->pluck('Instrument_ID')
                ->push($instrument->Instrument_ID);

            $moreFromCategory = MusicInstrument::with('photo')
                ->where('Category_ID', $instrument->Category_ID)
                ->whereNotIn('Instrument_ID', $excludeIds)
                ->inRandomOrder()
                ->limit(3 - $similarInstruments->count())
                ->get();

            $similarInstruments = $similarInstruments->merge($moreFromCategory);
        }

        $favoriteInstrumentIds = auth()->check()
            ? Favorite::where('User_ID', auth()->id())
                ->whereNotNull('Instrument_ID')
                ->pluck('Instrument_ID')
                ->toArray()
            : [];

        return view('pages.tool', compact('instrument', 'similarInstruments', 'favoriteInstrumentIds'));
    }

}
