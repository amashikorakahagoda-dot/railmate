<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StationController extends Controller
{
    public function index()
    {
        $stations = Station::orderBy('station_name')->paginate(20);
        return view('admin.stations.index', compact('stations'));
    }
    
    public function create()
    {
        return view('admin.stations.create');
    }
    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'station_code' => 'required|string|max:10|unique:stations',
            'station_name' => 'required|string|max:100',
            'station_name_si' => 'nullable|string|max:100',
            'station_name_ta' => 'nullable|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'nullable|string',
            'district' => 'nullable|string|max:50',
            'province' => 'nullable|string|max:50',
            'is_active' => 'boolean'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        Station::create($request->all());
        
        return redirect()->route('admin.stations.index')
            ->with('success', 'Station created successfully');
    }
    
    public function show($id)
    {
        $station = Station::with(['routeStations.route.train', 'journeysFrom', 'journeysTo'])
            ->findOrFail($id);
        return view('admin.stations.show', compact('station'));
    }
    
    public function edit($id)
    {
        $station = Station::findOrFail($id);
        return view('admin.stations.edit', compact('station'));
    }
    
    public function update(Request $request, $id)
    {
        $station = Station::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'station_code' => 'required|string|max:10|unique:stations,station_code,' . $id,
            'station_name' => 'required|string|max:100',
            'station_name_si' => 'nullable|string|max:100',
            'station_name_ta' => 'nullable|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address' => 'nullable|string',
            'district' => 'nullable|string|max:50',
            'province' => 'nullable|string|max:50',
            'is_active' => 'boolean'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $station->update($request->all());
        
        return redirect()->route('admin.stations.index')
            ->with('success', 'Station updated successfully');
    }
    
    public function destroy($id)
    {
        $station = Station::findOrFail($id);
        
        // Check if station has journeys
        if ($station->journeysFrom()->count() > 0 || $station->journeysTo()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete station with existing journeys');
        }
        
        $station->delete();
        
        return redirect()->route('admin.stations.index')
            ->with('success', 'Station deleted successfully');
    }
    
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No stations selected');
        }
        
        Station::whereIn('id', $ids)->delete();
        
        return redirect()->back()->with('success', 'Selected stations deleted successfully');
    }
}