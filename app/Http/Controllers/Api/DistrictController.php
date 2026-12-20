<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\District;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => District::all(),
        ], 200);
    }

    public function indexByCity(City $city)
    {
        return response()->json([
            'data' => $city->districts,
        ], 200);
    }

    public function show($id)
    {
        $district = District::find($id);

        if (!$district) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        return response()->json(['data' => $district], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => 'required|exists:cities,id',
            'code' => 'required|string|max:15|unique:districts,code',
            'name' => 'required|string|max:255',
        ]);

        $district = District::create($validated);

        return response()->json(['data' => $district], 201);
    }

    public function update(Request $request, $id)
    {
        $district = District::find($id);

        if (!$district) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        $validated = $request->validate([
            'city_id' => 'sometimes|required|exists:cities,id',
            'code' => 'sometimes|required|string|max:15|unique:districts,code,' . $district->id,
            'name' => 'sometimes|required|string|max:255',
        ]);

        $district->update($validated);

        return response()->json(['data' => $district], 200);
    }

    public function destroy($id)
    {
        $district = District::find($id);

        if (!$district) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        $district->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $district = District::onlyTrashed()->find($id);

        if (!$district) {
            return response()->json(['message' => 'Data not found.'], 404);
        }

        $city = City::withTrashed()->find($district->city_id);
        if (!$city || $city->trashed()) {
            return response()->json([
                'message' => 'City is deleted.'
            ], 409);
        }

        $district->restore();

        return response()->json([
            'data' => $district,
        ], 200);
    }
}