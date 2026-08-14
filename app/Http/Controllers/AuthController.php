<?php
// app/Http/Controllers/AuthController.php (Web සඳහා)

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
   public function register(Request $request)
{
    // 1. Validation (මෙතනට 'role' එක එකතු කළා)
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'phone' => 'nullable|string|max:15',
        'role' => 'required|in:user,admin', // මෙතන තමයි Role එක Validate කරන්නේ
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    // 2. User සාදන්න (මෙතනට 'role' එක එකතු කළා)
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'phone' => $request->phone ?? 'N/A',
        'role' => $request->role, // 👈 Form එකෙන් එන role එක මෙතනට Save වෙයි
    ]);

    // 3. Userව Login කරවන්න
    Auth::login($user);

    // 4. Role එක අනුව Redirect කරන්න
    if ($user->role === 'admin') {
        return redirect('/admin')->with('success', 'Admin Registration successful!');
    } else {
        return redirect('/passenger/dashboard')->with('success', 'Registration successful! Welcome to RailMate.');
    }
}
   public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        // 🟢 මෙතන තමයි Smart Redirect එක වෙන්නේ
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            return redirect('/admin')->with('success', 'Welcome back, Admin!');
        } else {
            // Passenger අයට Passenger Dashboard එකට යන්න
            return redirect('/passenger/dashboard')->with('success', 'Welcome back, Passenger!');
        }
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
}
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}