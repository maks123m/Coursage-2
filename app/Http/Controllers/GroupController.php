<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\MusicGroup;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $query = MusicGroup::query();

        if ($request->filled('search')) {
            $query->where('Name', 'like', '%' . $request->search . '%'); //про лайк помнить
        }

        if ($request->filled('genre')) {
            $genreId = match ($request->genre) {
                'Рок' => 1,
                'Поп' => 2,
                default => 3,
            };
            $query->where('Genre_ID', $genreId);
        }

        $groups = $query->paginate(6)->withQueryString();
        
        $favoriteGroupIds = auth()->check()
            ? Favorite::where('User_ID', auth()->id())->whereNotNull('Group_ID')->pluck('Group_ID')->toArray()
            : [];

        return view('pages.groups', compact('groups', 'favoriteGroupIds'));
    }

    public function show($id)
    {
        $group = MusicGroup::findOrFail($id);
        return view('pages.group', compact('group'));
    }
}
