<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\Train;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::with(['train', 'startStation', 'endStation'])
           ->orderBy('name') 
            ->paginate(20);
        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        $trains = Train::where('is_active', true)->get();
        $stations = Station::where('is_active', true)->orderBy('station_name')->get();
        return view('admin.routes.create', compact('trains', 'stations'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'route_name' => 'required|string|max:100',
            'train_id' => 'required|exists:trains,id',
            'start_station_id' => 'required|exists:stations,id',
            'end_station_id' => 'required|exists:stations,id|different:start_station_id',
            'distance_km' => 'nullable|numeric|min:0',
            'estimated_duration_minutes' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Route::create([
           'name' => $request->route_name,
            'train_id' => $request->train_id,
            'start_station_id' => $request->start_station_id,
            'end_station_id' => $request->end_station_id,
            'distance_km' => $request->distance_km ?? 0,
            'estimated_duration_minutes' => $request->estimated_duration_minutes ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.routes.index')
            ->with('success', 'Route created successfully');
    }

    public function edit($id)
    {
        $route = Route::findOrFail($id);
        $trains = Train::where('is_active', true)->get();
        $stations = Station::where('is_active', true)->orderBy('station_name')->get();

        return view('admin.routes.edit', compact('route', 'trains', 'stations'));
    }

   public function update(Request $request, $id)
{
    $route = Route::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:100',
        'train_id' => 'required|exists:trains,id',
        'start_station_id' => 'required|exists:stations,id',
        'end_station_id' => 'required|exists:stations,id|different:start_station_id',
        'distance_km' => 'nullable|numeric|min:0',
        'estimated_duration_minutes' => 'nullable|integer|min:0',
        'is_active' => 'boolean'
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $route->update([
        'name' => $request->name,
        'train_id' => $request->train_id,
        'start_station_id' => $request->start_station_id,
        'end_station_id' => $request->end_station_id,
        'distance_km' => $request->distance_km ?? 0,
        'estimated_duration_minutes' => $request->estimated_duration_minutes ?? 0,
        'is_active' => $request->has('is_active') ? 1 : 0,
    ]);

    return redirect()->route('admin.routes.index')
        ->with('success', 'Route updated successfully');
}
    public function destroy($id)
    {
        $route = Route::findOrFail($id);
        $route->delete();

        return redirect()->route('admin.routes.index')
            ->with('success', 'Route deleted successfully');
    }
}