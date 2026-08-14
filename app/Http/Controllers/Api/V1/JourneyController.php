<?php
// app/Http/Controllers/Api/V1/JourneyController.php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use App\Models\JourneyLog;
use App\Models\Route;
use App\Models\Station;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class JourneyController extends Controller
{
    /**
     * ගමන ආරම්භ කිරීම
     */
    public function start(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'train_id' => 'required|exists:trains,id',
            'route_id' => 'required|exists:routes,id',
            'boarding_station_id' => 'required|exists:stations,id',
            'destination_station_id' => 'required|exists:stations,id|different:boarding_station_id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // User දැනටමත් Active Journey එකක් තියෙනවද කියලා Check කිරීම
        $activeJourney = Journey::where('user_id', $request->user()->id)
                                ->where('status', 'active')
                                ->first();

        if ($activeJourney) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active journey. Please end it first.',
                'data' => $activeJourney
            ], 400);
        }

        // Route එකේ Station අනුපිළිවෙල ගන්න
        $routeStations = Route::find($request->route_id)
                              ->routeStations()
                              ->orderBy('stop_order')
                              ->get();

        $boardingOrder = $routeStations->where('station_id', $request->boarding_station_id)->first()?->stop_order;
        $destinationOrder = $routeStations->where('station_id', $request->destination_station_id)->first()?->stop_order;

        if (!$boardingOrder || !$destinationOrder || $destinationOrder <= $boardingOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid station order. Destination station must be after boarding station.'
            ], 400);
        }

        // Journey එක Database එකට Save කිරීම
        $journey = Journey::create([
            'user_id' => $request->user()->id,
            'train_id' => $request->train_id,
            'route_id' => $request->route_id,
            'boarding_station_id' => $request->boarding_station_id,
            'destination_station_id' => $request->destination_station_id,
            'start_time' => now(),
            'status' => 'active'
        ]);

        // Initial Distance Calculation
        $totalDistance = $this->calculateDistance($routeStations, $boardingOrder, $destinationOrder);
        $journey->total_distance_km = $totalDistance;
        $journey->save();

        // Initial Log එක Save කිරීම
        JourneyLog::create([
            'journey_id' => $journey->id,
            'station_id' => $request->boarding_station_id,
            'current_station_order' => $boardingOrder,
            'next_station_order' => $boardingOrder + 1,
            'distance_remaining' => $totalDistance,
            'alert_type' => 'station_arrival',
            'notification_sent' => true,
            'logged_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Journey started successfully',
            'data' => [
                'journey' => $journey->load(['train', 'route', 'boardingStation', 'destinationStation']),
                'total_distance_km' => $totalDistance,
                'boarding_station' => $journey->boardingStation,
                'destination_station' => $journey->destinationStation,
                'route_stations' => $routeStations->whereBetween('stop_order', [$boardingOrder, $destinationOrder])->values()
            ]
        ], 201);
    }

    /**
     * ගමන අවසන් කිරීම
     */
    public function end(Request $request, $id)
    {
        $journey = Journey::where('user_id', $request->user()->id)
                         ->where('id', $id)
                         ->first();

        if (!$journey) {
            return response()->json([
                'success' => false,
                'message' => 'Journey not found'
            ], 404);
        }

        if ($journey->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Journey is already completed or cancelled'
            ], 400);
        }

        $journey->status = 'completed';
        $journey->end_time = now();
        $journey->save();

        return response()->json([
            'success' => true,
            'message' => 'Journey completed',
            'data' => $journey
        ]);
    }

    /**
     * ක්‍රියාත්මක ගමන ලබා ගැනීම
     */
    public function activeJourney(Request $request)
    {
        $journey = Journey::where('user_id', $request->user()->id)
                         ->where('status', 'active')
                         ->with(['train', 'route', 'boardingStation', 'destinationStation', 'journeyLogs' => function($query) {
                             $query->latest()->limit(1);
                         }])
                         ->first();

        if (!$journey) {
            return response()->json([
                'success' => false,
                'message' => 'No active journey found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $journey
        ]);
    }

    /**
     * 🌟 වඩාත්ම වැදගත් කොටස: GPS Location එක ලබා ගෙන Station හඳුනාගෙන Alerts යැවීම
     */
    public function logLocation(Request $request, $id)
    {
        $journey = Journey::where('user_id', $request->user()->id)
                         ->where('id', $id)
                         ->where('status', 'active')
                         ->first();

        if (!$journey) {
            return response()->json([
                'success' => false,
                'message' => 'Active journey not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'speed' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // 1. ළඟම Station එක සොයා ගැනීම (Haversine Formula)
        $nearestStation = $this->findNearestStation($request->latitude, $request->longitude);

        if ($nearestStation) {
            // 2. මේ Station එක Journey Route එකේ තියෙනවද, ඒ වගේම ඉදිරියට තියෙන Station එකක්ද කියලා Check කිරීම
            $routeStation = $journey->route->routeStations()
                                    ->where('station_id', $nearestStation->id)
                                    ->where('stop_order', '>', $this->getCurrentStopOrder($journey))
                                    ->first();

            if ($routeStation) {
                // 3. අදාළ Alert Type එක තීරණය කිරීම (Station Arrival / Destination Alert / Destination Arrival)
                $alertType = $this->determineAlertType($journey, $routeStation);

                // 4. Journey Log එක Save කිරීම
                $log = JourneyLog::create([
                    'journey_id' => $journey->id,
                    'station_id' => $nearestStation->id,
                    'current_station_order' => $routeStation->stop_order,
                    'next_station_order' => $routeStation->stop_order + 1,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'speed' => $request->speed,
                    'distance_remaining' => $this->calculateRemainingDistance($journey, $routeStation->stop_order),
                    'alert_type' => $alertType,
                    'notification_sent' => false,
                    'logged_at' => now()
                ]);

                // 5. 🚀 මෙතන තමයි App එකට Alert එක යවන්නේ
                $alertResponse = $this->triggerUserAlert($journey, $alertType, $nearestStation->station_name);

                return response()->json([
                    'success' => true,
                    'message' => 'Location logged',
                    'data' => [
                        'current_station' => $nearestStation,
                        'next_station' => $this->getNextStation($journey, $routeStation->stop_order),
                        'alert_type' => $alertType,
                        'distance_remaining' => $this->calculateRemainingDistance($journey, $routeStation->stop_order),
                        'alert_response' => $alertResponse // 👈 App එකට Sound/Vibration යවන්න මේක අවශ්‍යයි
                    ]
                ]);
            }
        }

        // Station එකක් හමු නොවුනොත් (Train එක ගමන් කරමින් තියෙනවා නම්)
        return response()->json([
            'success' => true,
            'message' => 'Location logged but no station detected',
            'data' => []
        ]);
    }

   
    public function history(Request $request)
    {
        $journeys = Journey::where('user_id', $request->user()->id)
                          ->where('status', 'completed')
                          ->with(['train', 'boardingStation', 'destinationStation'])
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $journeys
        ]);
    }

    public function toggleFavorite(Request $request, $id)
    {
        $journey = Journey::where('user_id', $request->user()->id)
                         ->where('id', $id)
                         ->first();

        if (!$journey) {
            return response()->json([
                'success' => false,
                'message' => 'Journey not found'
            ], 404);
        }

        $journey->is_favorite = !$journey->is_favorite;
        $journey->save();

        return response()->json([
            'success' => true,
            'message' => $journey->is_favorite ? 'Added to favorites' : 'Removed from favorites',
            'data' => ['is_favorite' => $journey->is_favorite]
        ]);
    }

    public function sosAlert(Request $request)
    {
        $user = $request->user();

        $emergencyContacts = $user->emergencyContacts;
        $journey = Journey::where('user_id', $user->id)
                         ->where('status', 'active')
                         ->first();

        return response()->json([
            'success' => true,
            'message' => 'SOS alert sent successfully',
            'data' => [
                'contacted' => $emergencyContacts->pluck('contact_name', 'contact_phone'),
                'location' => $journey ? $journey->boardingStation : null
            ]
        ]);
    }

    // ================= Helper Functions ================= //

    private function calculateDistance($routeStations, $fromOrder, $toOrder)
    {
        return $toOrder - $fromOrder; 
    }

    /**
     * ළඟම Station එක සොයා ගැනීම (Haversine Formula)
     */
    private function findNearestStation($lat, $lng)
    {
        return Station::selectRaw("id, station_name, latitude, longitude,
            ( 6371 * acos( cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)) ) ) AS distance", 
            [$lat, $lng, $lat])
            ->having('distance', '<', 0.5) // 0.5km ඇතුලත තියෙන Station එක පමණක් ගන්න
            ->orderBy('distance')
            ->first();
    }

    private function getCurrentStopOrder($journey)
    {
        $lastLog = $journey->journeyLogs()->latest()->first();
        return $lastLog ? $lastLog->current_station_order : 0;
    }

    /**
     * Alert Type එක තීරණය කිරීම
     */
    private function determineAlertType($journey, $routeStation)
    {
        if ($routeStation->station_id === $journey->destination_station_id) {
            return 'destination_arrival';
        }

        $nextStation = $this->getNextStation($journey, $routeStation->stop_order);
        if ($nextStation && $nextStation->id === $journey->destination_station_id) {
            return 'destination_alert';
        }

        return 'station_arrival';
    }

    private function getNextStation($journey, $currentOrder)
    {
        $nextRouteStation = $journey->route->routeStations()
                                    ->where('stop_order', '>', $currentOrder)
                                    ->orderBy('stop_order')
                                    ->first();

        return $nextRouteStation ? $nextRouteStation->station : null;
    }

    private function calculateRemainingDistance($journey, $currentOrder)
    {
        return $journey->total_distance_km - $currentOrder; 
    }

    /**
     * 🚀 App එකට යැවිය යුතු Alert Data (Sound/Vibration සහිතව) හැදීම
     */
    private function triggerUserAlert($journey, $alertType, $stationName)
    {
        $title = "🚆 RailMate Alert";
        $message = "";
        $sound = "default";
        $vibrate = false;

        switch ($alertType) {
            case 'destination_arrival':
                $message = "You have reached $stationName. Please get down!";
                $sound = "loud_alarm.mp3"; // App එකේ තියෙන ලොකු හඬ ඇති Sound එක
                $vibrate = true;
                break;
            case 'destination_alert':
                $message = "Next station is $stationName. Please get ready!";
                $sound = "soft_alarm.mp3"; // App එකේ තියෙන මෘදු Sound එක
                $vibrate = true;
                break;
            case 'station_arrival':
                $message = "Train stopped at $stationName.";
                $sound = "notification.mp3"; // App එකේ තියෙන සාමාන්‍ය Sound එක
                $vibrate = false;
                break;
        }

        // (Option) Firebase හරහා Push Notification යැවීමට නම් මෙතන Logic එකක් අලවන්න
        // $user = User::find($journey->user_id);
        // $user->notify(new TrainAlertNotification($title, $message, $sound));

        return [
            'alert_type' => $alertType,
            'title' => $title,
            'message' => $message,
            'sound' => $sound,
            'vibrate' => $vibrate
        ];
    }
        /**
     * 🌟 ගමන Live Track කිරීමට අවශ්‍ය Data එක (Map එකට සහ Alerts වලට)
     */
    public function track(Request $request, $id)
    {
        $journey = Journey::where('user_id', $request->user()->id)
                         ->where('id', $id)
                         ->with([
                             'train', 
                             'route.routeStations.station', // මේකෙන් Route එකේ තියෙන ඔක්කොම Stations ගන්න
                             'boardingStation', 
                             'destinationStation'
                         ])
                         ->first();

        if (!$journey) {
            return response()->json([
                'success' => false,
                'message' => 'Journey not found'
            ], 404);
        }

        // 🟢 අන්තිමට ලොග් වුනු GPS එක ගන්න
        $latestLog = JourneyLog::where('journey_id', $id)->latest()->first();

        // 🟢 Route එකේ තියෙන ඔක්කොම ස්ටේෂන්ස් ටික අරගෙන array එකක් හදන්න
        $allRouteStations = $journey->route->routeStations->map(function($routeStation) {
            return [
                'id' => $routeStation->station->id,
                'name' => $routeStation->station->station_name,
                'lat' => (float) $routeStation->station->latitude,
                'lng' => (float) $routeStation->station->longitude,
            ];
        });

        // 🟢 Boarding සහ Destination අතර තියෙන Stations විතරක් පෙරාගන්න (Route Line එක ඇඳීමට)
        $filteredRoute = $allRouteStations->filter(function($station) use ($journey, $allRouteStations) {
            $boardingOrder = $allRouteStations->where('id', $journey->boarding_station_id)->keys()->first();
            $destinationOrder = $allRouteStations->where('id', $journey->destination_station_id)->keys()->first();
            
            $currentOrder = $allRouteStations->where('id', $station['id'])->keys()->first();
            
            // Boarding එකේ ඉඳන් Destination එක වෙනකම් විතරක් ගන්න
            return $currentOrder >= $boardingOrder && $currentOrder <= $destinationOrder;
        })->values();

        // 🟢 Backend එකෙන් ගණනය කරපු Alert Type එක එවන්න
        return response()->json([
            'success' => true,
            'data' => [
                'journey_logs' => $latestLog ? [$latestLog] : [],
                'stations_route' => $filteredRoute, // 🟢 මේක තමයි Map එකට Route එක අඳින්න ඕනේ
                'current_station_name' => $latestLog->current_station_name ?? null, // මෙතන DB එකේ නම අනුව වෙනස් කරගන්න (station_name හෝ current_station)
                'alert_type' => $latestLog->alert_type ?? null,
            ]
        ]);
    }
}