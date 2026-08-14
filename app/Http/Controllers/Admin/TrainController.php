<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Train;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TrainController extends Controller
{
    public function index()
    {
        $trains = Train::withCount('routes')->orderBy('train_name')->paginate(20);
        return view('admin.trains.index', compact('trains'));
    }
    
    public function create()
    {
        return view('admin.trains.create');
    }
    
  public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'train_number' => 'required|string|max:20|unique:trains',
        'train_name' => 'required|string|max:100',
        'train_name_si' => 'nullable|string|max:100',
        'train_type' => 'required|in:Express,Intercity,Local,Night Mail,Long Distance',
        'capacity' => 'nullable|integer|min:0',
        'is_active' => 'boolean'
    ]);
    
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }
    
    // 👇 මෙතනට 'number' එක එකතු කරන්න
    Train::create([
        'train_number' => $request->train_number,
        'train_name' => $request->train_name,
        'name' => $request->train_name,
        'number' => $request->train_number, // 👈 මේ පේළිය එකතු කරන්න
        'train_type' => $request->train_type,
        'capacity' => $request->capacity,
        'is_active' => $request->is_active ?? true,
    ]);
    
    return redirect()->route('admin.trains.index')
        ->with('success', 'Train created successfully');
}
    public function show($id)
    {
        $train = Train::with(['routes.routeStations.station', 'journeys'])
            ->findOrFail($id);
        return view('admin.trains.show', compact('train'));
    }
    
    public function edit($id)
    {
        $train = Train::findOrFail($id);
        return view('admin.trains.edit', compact('train'));
    }
    
   public function update(Request $request, $id)
{
    $train = Train::findOrFail($id);
    
    $validator = Validator::make($request->all(), [
        'train_number' => 'required|string|max:20|unique:trains,train_number,' . $id,
        'train_name' => 'required|string|max:100',
        'train_name_si' => 'nullable|string|max:100',
        'train_type' => 'required|in:Express,Intercity,Local,Night Mail,Long Distance',
        'capacity' => 'nullable|integer|min:0',
        'is_active' => 'boolean'
    ]);
    
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }
    
    // 👇 මෙතන තමයි වෙනස. $train->update($request->all()) වෙනුවට පහත කෝඩ් එක පාවිච්චි කරන්න
    $train->update([
        'train_number' => $request->train_number,
        'train_name' => $request->train_name,
        'name' => $request->train_name,
        'number' => $request->train_number, // 👈 මේක Update කරනකොටත් අනිවාර්යයි
        'train_type' => $request->train_type,
        'capacity' => $request->capacity,
        'is_active' => $request->is_active,
    ]);
    
    return redirect()->route('admin.trains.index')
        ->with('success', 'Train updated successfully');
}
    public function destroy($id)
    {
        $train = Train::findOrFail($id);
        
        // Check if train has active journeys
        if ($train->journeys()->where('status', 'active')->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete train with active journeys');
        }
        
        $train->delete();
        
        return redirect()->route('admin.trains.index')
            ->with('success', 'Train deleted successfully');
    }
    
    public function toggleStatus($id)
    {
        $train = Train::findOrFail($id);
        $train->update(['is_active' => !$train->is_active]);
        
        return redirect()->back()->with('success', 'Train status updated successfully');
    }
}