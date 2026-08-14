<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('journeys')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('admin.users.index', compact('users'));
    }
    
    public function show($id)
    {
        $user = User::with(['journeys' => function($query) {
                $query->with(['fromStation', 'toStation', 'train'])
                    ->orderBy('created_at', 'desc')
                    ->limit(20);
            }, 'feedback', 'alerts'])
            ->findOrFail($id);
        
        $journeyStats = [
            'total' => $user->journeys()->count(),
            'active' => $user->journeys()->where('status', 'active')->count(),
            'completed' => $user->journeys()->where('status', 'completed')->count(),
            'cancelled' => $user->journeys()->where('status', 'cancelled')->count()
        ];
        
        $feedbackAvg = $user->feedback()->avg('rating') ?? 0;
        
        return view('admin.users.show', compact('user', 'journeyStats', 'feedbackAvg'));
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }
    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:15|unique:users,phone,' . $id,
            'is_admin' => 'boolean',
            'password' => 'nullable|string|min:6|confirmed'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $data = $request->only(['name', 'email', 'phone', 'is_admin']);
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully');
    }
    
    public function destroy($id)
    {
        // Prevent deleting own account
        if ($id == auth()->id()) {
            return redirect()->back()->with('error', 'Cannot delete your own account');
        }
        
        $user = User::findOrFail($id);
        
        // Check if user has active journeys
        if ($user->journeys()->where('status', 'active')->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete user with active journeys');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully');
    }
    
    public function toggleAdmin($id)
    {
        // Prevent changing own admin status
        if ($id == auth()->id()) {
            return redirect()->back()->with('error', 'Cannot change your own admin status');
        }
        
        $user = User::findOrFail($id);
        $user->update(['is_admin' => !$user->is_admin]);
        
        $status = $user->is_admin ? 'admin' : 'user';
        return redirect()->back()->with('success', "User promoted to {$status} successfully");
    }
    
    public function export()
    {
        $users = User::all();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users.csv"',
        ];
        
        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Joined', 'Admin', 'Journeys']);
            
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone,
                    $user->created_at->format('Y-m-d'),
                    $user->is_admin ? 'Yes' : 'No',
                    $user->journeys()->count()
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}