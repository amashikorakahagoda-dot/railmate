<?php
// app/Http/Controllers/Api/V1/StationController.php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StationController extends Controller
{
    public function index(Request $request)
    {
        $query = Station::active();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name_en', 'LIKE', "%{$search}%")
                  ->orWhere('name_si', 'LIKE', "%{$search}%")
                  ->orWhere('station_code', 'LIKE', "%{$search}%");
            });
        }

        if ($request->has('district')) {
            $query->where('district', $request->district);
        }

        $stations = $query->orderBy('name_en')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $stations
        ]);
    }

    public function show($id)
    {
        $station = Station::with(['routeStations' => function($query) {
            $query->orderBy('stop_order');
        }])->find($id);

        if (!$station) {
            return response()->json([
                'success' => false,
                'message' => 'Station not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $station
        ]);
    }

    public function nearby(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'sometimes|numeric|min:1|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $radius = $request->radius ?? 10;
        $stations = Station::active()
                          ->nearby($request->latitude, $request->longitude, $radius)
                          ->orderBy('distance')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $stations
        ]);
    }

    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:2'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required',
                'errors' => $validator->errors()
            ], 422);
        }

        $stations = Station::active()
                          ->where('name_en', 'LIKE', "%{$request->q}%")
                          ->orWhere('name_si', 'LIKE', "%{$request->q}%")
                          ->orWhere('station_code', 'LIKE', "%{$request->q}%")
                          ->limit(10)
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $stations
        ]);
    }
}