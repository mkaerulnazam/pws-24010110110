<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => City::all(),
        ], 200);
    }

    public function indexByProvince(Province $province)
    {
        return response()->json([
            'data' => $province->cities,
        ], 200);
    }

    public function show($id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        return response()->json(['data' => $city], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'province_id' => 'required|exists:provinces,id',
            'code' => 'required|string|max:10|unique:cities,code',
            'name' => 'required|string|max:255',
        ]);

        $city = City::create($validated);

        return response()->json(['data' => $city], 201);
    }

    public function update(Request $request, $id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        $validated = $request->validate([
            'province_id' => 'sometimes|required|exists:provinces,id',
            'code' => 'sometimes|required|string|max:10|unique:cities,code,' . $city->id,
            'name' => 'sometimes|required|string|max:255',
        ]);

        $city->update($validated);

        return response()->json(['data' => $city], 200);
    }

    public function destroy($id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        if ($city->districts()->exists()) {
            return response()->json([
                'message' => 'City cannot be deleted because it still has districts.'
            ], 409);
        }

        $city->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $city = City::onlyTrashed()->find($id);

        if (!$city) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        $province = Province::withTrashed()->find($city->province_id);
        if (!$province || $province->trashed()) {
            return response()->json([
                'message' => 'Province is deleted.'
            ], 409);
        }

        $city->restore();

        return response()->json([
            'data' => $city,
        ], 200);
    }
}