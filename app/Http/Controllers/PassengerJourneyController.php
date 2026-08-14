<?php

namespace App\Http\Controllers;

use App\Models\Journey;
use App\Models\Station;
use App\Models\Train;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PassengerJourneyController extends Controller
{
    // 1. Start Journey Form එක පෙන්වන කොටස
    public function create()
    {
        $stations = Station::all();
        $trains = Train::all();
        return view('passenger.start-journey', compact('stations', 'trains'));
    }

    // 2. Journey එක Start කරන කොටස (Database එකට Save කිරීම)
   public function store(Request $request)
{
    $request->validate([
        'train_id' => 'required|exists:trains,id',
        'boarding_station_id' => 'required|exists:stations,id',  // 👈 මෙතන from_station_id වෙනුවට boarding_station_id
        'destination_station_id' => 'required|exists:stations,id|different:boarding_station_id', // 👈 මෙතන to_station_id වෙනුවට destination_station_id
    ]);

    // Database එකට Journey එක Save කිරීම
    $journey = Journey::create([
        'user_id' => Auth::id(),
        'train_id' => $request->train_id,
        'boarding_station_id' => $request->boarding_station_id, // 👈 මෙතන වෙනස් කරන්න
        'destination_station_id' => $request->destination_station_id, // 👈 මෙතන වෙනස් කරන්න
        'start_time' => now(),
        'status' => 'active'
    ]);

    return redirect()->route('passenger.journey.track', $journey->id);
}

    // 3. Journey එක Track කරන Screen එක (මෙතන තමයි Live Map/Alarm එක පෙන්වන්නේ)
   public function track($id)
{
    // 👇 මෙතන 'fromStation' සහ 'toStation' වෙනුවට Model එකේ තියෙන නිවැරදි නම් දාන්න
    $journey = Journey::with(['train', 'boardingStation', 'destinationStation'])->findOrFail($id);
    
    // ආරක්ෂාව: මේ Journey එක අයිති කරන්නේ මේ Passengerටමද?
    if ($journey->user_id !== Auth::id()) {
        abort(403, 'Unauthorized');
    }

    return view('passenger.track-journey', compact('journey'));
}
    // 🟢 මේක තමයි Map එකට JSON Data එක එවන්න ඕනේ function එක
    public function apiTrack($id)
    {
        $journey = Journey::where('user_id', auth()->id())
                         ->where('id', $id)
                         ->with(['train.routeStations.station', 'boardingStation', 'destinationStation'])
                         ->first();

        if (!$journey) {
            return response()->json(['success' => false, 'message' => 'Journey not found'], 404);
        }

        $latestLog = \App\Models\JourneyLog::where('journey_id', $id)->latest()->first();

        $allRouteStations = collect([]);
        if ($journey->train) {
            $allRouteStations = $journey->train->routeStations->map(function($routeStation) {
                return [
                    'id' => $routeStation->station->id,
                    'name' => $routeStation->station->station_name,
                    'lat' => (float) $routeStation->station->latitude,
                    'lng' => (float) $routeStation->station->longitude,
                ];
            });

            $filteredRoute = $allRouteStations->filter(function($station) use ($journey, $allRouteStations) {
                $boardingOrder = $allRouteStations->where('id', $journey->boarding_station_id)->keys()->first();
                $destinationOrder = $allRouteStations->where('id', $journey->destination_station_id)->keys()->first();
                $currentOrder = $allRouteStations->where('id', $station['id'])->keys()->first();
                return $currentOrder >= $boardingOrder && $currentOrder <= $destinationOrder;
            })->values();
        } else {
            $filteredRoute = collect([]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'journey_logs' => $latestLog ? [$latestLog] : [],
                'stations_route' => $filteredRoute,
                'current_station_name' => $latestLog->current_station_name ?? null,
                'alert_type' => $latestLog->alert_type ?? null,
            ]
        ]);
    }
}