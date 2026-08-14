<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Route;
use App\Models\Train;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('route.train')
            ->orderBy('day_of_week')
            ->orderBy('departure_time')
            ->paginate(30);
        return view('admin.schedules.index', compact('schedules'));
    }
    
    public function create()
    {
        $routes = Route::with('train')->where('is_active', true)->get();
        $trains = Train::where('is_active', true)->get();
        return view('admin.schedules.create', compact('routes', 'trains'));
    }
    
    public function store(Request $request)
    {
        // Single schedule creation (if needed)
        $validator = Validator::make($request->all(), [
            'route_id' => 'required|exists:routes,id',
            'train_id' => 'required|exists:trains,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday,Daily',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'is_active' => 'boolean'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        Schedule::create([
            'route_id' => $request->route_id,
            'train_id' => $request->train_id,
            'day_of_week' => $request->day_of_week,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);
        
        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule created successfully');
    }
    
    public function show($id)
    {
        $schedule = Schedule::with('route.train')->findOrFail($id);
        return view('admin.schedules.show', compact('schedule'));
    }
    
   public function edit($id)
{
    $schedule = Schedule::findOrFail($id);
    $routes = Route::with('train')->where('is_active', true)->get();
    
    // 👇 මේ පේළිය එකතු කරන්න
    $trains = Train::where('is_active', true)->get();
    
    return view('admin.schedules.edit', compact('schedule', 'routes', 'trains'));
}
    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'route_id' => 'required|exists:routes,id',
            'train_id' => 'required|exists:trains,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday,Daily',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'is_active' => 'boolean'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $schedule->update([
            'route_id' => $request->route_id,
            'train_id' => $request->train_id,
            'day_of_week' => $request->day_of_week,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);
        
        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule updated successfully');
    }
    
    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();
        
        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule deleted successfully');
    }
    
    public function bulkCreate(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'train_id' => 'required|exists:trains,id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'days' => 'required|array|min:1',
            'days.*' => 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'
        ]);
        
        $created = 0;
        foreach ($request->days as $day) {
            Schedule::create([
                'route_id' => $request->route_id,
                'train_id' => $request->train_id,
                'day_of_week' => $day,
                'departure_time' => $request->departure_time,
                'arrival_time' => $request->arrival_time,
                'is_active' => true
            ]);
            $created++;
        }
        
        return redirect()->route('admin.schedules.index')
            ->with('success', $created . ' schedules created successfully');
    }
}