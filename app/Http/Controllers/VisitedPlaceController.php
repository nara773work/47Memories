<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\VisitedPlace;
use Illuminate\Http\Request;

class VisitedPlaceController extends Controller
{
    /**
     * 市区町村を検索する
     */
    public function search(Request $request, Trip $trip)
    {
        $keyword = $request->query('keyword');

        $places = VisitedPlace::where(
            'prefecture_id',
            $trip->prefecture_id
        )
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('name', 'like', '%'.$keyword.'%');
            })
            ->orderBy('name')
            ->limit(20)
            ->get([
                'id',
                'name',
                'latitude',
                'longitude',
            ]);

        return response()->json($places);
    }

    /**
     * 旅行に訪問した市区町村を登録する
     */
    public function store(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'visited_place_id' => [
                'required',
                'integer',
                'exists:visited_places,id',
            ],
        ]);

        $place = VisitedPlace::where('prefecture_id', $trip->prefecture_id)
            ->findOrFail($validated['visited_place_id']);

        $trip->visitedPlaces()->syncWithoutDetaching([
            $place->id,
        ]);

        return response()->json([
            'message' => '訪問した市区町村を登録しました。',
            'place' => $place,
        ]);
    }
}
