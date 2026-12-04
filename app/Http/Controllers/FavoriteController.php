<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\MusicGroup;
use App\Models\MusicInstrument;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $filter = $request->get('filter', 'all');

        if (!in_array($filter, ['all', 'groups', 'instruments'])) {
            $filter = 'all';
        }

        $favoriteGroups = collect();
        $favoriteInstruments = collect();

        $groupIds = Favorite::where('User_ID', $userId)
            ->whereNotNull('Group_ID')
            ->pluck('Group_ID');

        $instrumentIds = Favorite::where('User_ID', $userId)
            ->whereNotNull('Instrument_ID')
            ->pluck('Instrument_ID');

        if ($filter === 'all') {
            $favoriteGroups = MusicGroup::with('media')
                ->whereIn('Group_ID', $groupIds)
                ->get();

            $favoriteInstruments = MusicInstrument::with('photo')
                ->whereIn('Instrument_ID', $instrumentIds)
                ->get();
        } elseif ($filter === 'groups') {
            $favoriteGroups = MusicGroup::with('media')
                ->whereIn('Group_ID', $groupIds)
                ->paginate(6)
                ->withQueryString();
        } elseif ($filter === 'instruments') {
            $favoriteInstruments = MusicInstrument::with('photo')
                ->whereIn('Instrument_ID', $instrumentIds)
                ->paginate(6)
                ->withQueryString();
        }

        return view('pages.favourites', compact('favoriteGroups', 'favoriteInstruments', 'filter'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'type' => 'required|in:group,instrument',
            'id' => 'required|integer'
        ]);

        $userId = auth()->id();
        if (!$userId) {
            return response()->json(['status' => 'error', 'message' => 'Не авторизован'], 401);
        }

        $type = $request->type;
        $id = $request->id;

        $query = Favorite::where('User_ID', $userId);
        if ($type === 'group') {
            $query->where('Group_ID', $id);
        } else {
            $query->where('Instrument_ID', $id);
        }

        $favorite = $query->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Favorite::create([
                'User_ID' => $userId,
                'Group_ID' => $type === 'group' ? $id : null,
                'Instrument_ID' => $type === 'instrument' ? $id : null,
            ]);
            return response()->json(['status' => 'added']);
        }
    }
}
