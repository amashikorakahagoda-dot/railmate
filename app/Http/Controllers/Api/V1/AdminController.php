<?php
// app/Http/Controllers/Api/V1/AdminController.php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\Train;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Journey;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('admin');
    }

    // Station Management
    public function storeStation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'station_code' => 'required|unique:stations|max:10',
            'name_si' => 'required|max:100',
            'name_en' => 'required|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'district' => 'nullable|max:50',
            'province' => 'nullable|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $station = Station::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Station created successfully',
            'data' => $station
        ], 201);
    }

    public function updateStation(Request $request, $id)
    {
        $station = Station::find($id);
        if (!$station) {
            return response()->json([
                'success' => false,
                'message' => 'Station not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'station_code' => 'sometimes|unique:stations,station_code,'.$id.'|max:10',
            'name_si' => 'sometimes|max:100',
            'name_en' => 'sometimes|max:100',
            'latitude' => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
            'district' => 'nullable|max:50',
            'province' => 'nullable|max:50',
            'is_active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $station->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Station updated successfully',
            'data' => $station
        ]);
    }

    public function destroyStation($id)
    {
        $station = Station::find($id);
        if (!$station) {
            return response()->json([
                'success' => false,
                'message' => 'Station not found'
            ], 404);
        }

        $station->delete();

        return response()->json([
            'success' => true,
            'message' => 'Station deleted successfully'
        ]);
    }

    // Train Management
    public function storeTrain(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'train_number' => 'required|unique:trains|max:20',
            'train_name' => 'required|max:100',
            'train_type' => 'required|in:Express,Intercity,Local,Night Mail',
            'capacity' => 'nullable|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $train = Train::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Train created successfully',
            'data' => $train
        ], 201);
    }

    // Route Management
    public function storeRoute(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'train_id' => 'required|exists:trains,id',
            'route_name' => 'required|max:100',
            'direction' => 'required|in:up,down',
            'distance_km' => 'nullable|numeric',
            'estimated_duration_minutes' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $route = Route::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Route created successfully',
            'data' => $route
        ], 201);
    }

    // Users Management
    public function users(Request $request)
    {
        $users = User::withCount(['journeys' => function($query) {
                    $query->where('status', 'completed');
                }])
                ->orderBy('created_at', 'desc')
                ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    // Analytics
    public function analytics(Request $request)
    {
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $totalJourneys = Journey::count();
        $activeJourneys = Journey::where('status', 'active')->count();
        $totalStations = Station::count();
        $totalTrains = Train::count();
        $totalFeedback = Feedback::count();
        $averageRating = Feedback::avg('rating');

        $journeyStats = Journey::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'total_journeys' => $totalJourneys,
                'active_journeys' => $activeJourneys,
                'total_stations' => $totalStations,
                'total_trains' => $totalTrains,
                'total_feedback' => $totalFeedback,
                'average_rating' => round($averageRating, 2),
                'journey_stats' => $journeyStats
            ]
        ]);
    }

    // Send Notification to all users
    public function sendNotification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
            'message' => 'required',
            'type' => 'required|in:station_arrival,next_station,destination_alert,destination_arrival,delay,system'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Send to all users (implement push notification service)
        // Using Firebase Cloud Messaging or similar

        return response()->json([
            'success' => true,
            'message' => 'Notification sent to all users'
        ]);
    }
}