<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Station;
use App\Models\Train;
use App\Models\Route;
use App\Models\Journey;
use App\Models\Feedback;
use App\Models\Alert;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistics
        $totalUsers = User::count();
        $totalStations = Station::count();
        $totalTrains = Train::count();
        $totalRoutes = Route::count();
        $totalJourneys = Journey::count();
        $activeJourneys = Journey::where('status', 'active')->count();
        $totalFeedback = Feedback::count();
        $totalAlerts = Alert::count();
        
        // Recent journeys
        $recentJourneys = Journey::with(['user', 'boardingStation', 'destinationStation', 'train'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Popular routes
        $popularRoutes = Journey::select('route_id', DB::raw('count(*) as total'))
            ->with('route')
            ->groupBy('route_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
        
        // Monthly journey stats
        $monthlyStats = Journey::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('count(*) as total')
        )
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->limit(6)
        ->get();
        
        // Recent feedback
        $recentFeedback = Feedback::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // User growth
        $userGrowth = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as total')
        )
        ->where('created_at', '>=', Carbon::now()->subDays(30))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();
        
        // Alert statistics
        $alertStats = Alert::select('alert_type', DB::raw('count(*) as total'))
            ->groupBy('alert_type')
            ->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalStations',
            'totalTrains',
            'totalRoutes',
            'totalJourneys',
            'activeJourneys',
            'totalFeedback',
            'totalAlerts',
            'recentJourneys',
            'popularRoutes',
            'monthlyStats',
            'recentFeedback',
            'userGrowth',
            'alertStats'
        ));
    }
    
    public function analytics()
{
    // 1. Basic Stats
    $totalJourneys = Journey::count();
    $totalUsers = User::count();
    $avgRating = Feedback::avg('rating');
    $avgDuration = Journey::avg('duration_minutes');

    // 2. Feedback Types (ඔබේ Blade එකට Feedback Labels & Data අවශ්‍යයි)
    $feedbackStats = Feedback::select('feedback_type', DB::raw('count(*) as total'))
                             ->groupBy('feedback_type')
                             ->get();
    $feedbackLabels = $feedbackStats->pluck('feedback_type');
    $feedbackData = $feedbackStats->pluck('total');

    // 3. Hourly Activity (ඔබේ Blade එකට Hourly Labels & Data අවශ්‍යයි)
    $hourlyStats = Journey::select(DB::raw('HOUR(start_time) as hour'), DB::raw('count(*) as total'))
                          ->groupBy('hour')
                          ->orderBy('hour')
                          ->get();
    $hourlyLabels = $hourlyStats->pluck('hour')->map(function($h) { return $h . ':00'; });
    $hourlyData = $hourlyStats->pluck('total');

    // 4. Top 10 Trains (ඔබේ Blade එකට Train Labels & Data අවශ්‍යයි)
    $topTrains = Journey::select('train_id', DB::raw('count(*) as total'))
                        ->groupBy('train_id')
                        ->orderBy('total', 'desc')
                        ->limit(10)
                        ->with('train')
                        ->get();
    $trainsLabels = $topTrains->pluck('train.train_name');
    $trainsData = $topTrains->pluck('total');

    // 5. Top 10 Starting Stations (ඔබේ Blade එකට Station Labels & Data අවශ්‍යයි)
    $topStations = Journey::select('boarding_station_id', DB::raw('count(*) as total'))
                          ->groupBy('boarding_station_id')
                          ->orderBy('total', 'desc')
                          ->limit(10)
                          ->with('boardingStation')
                          ->get();
    $stationsLabels = $topStations->pluck('boardingStation.station_name');
    $stationsData = $topStations->pluck('total');

    return view('admin.analytics', compact(
        'totalJourneys', 'totalUsers', 'avgRating', 'avgDuration',
        'feedbackLabels', 'feedbackData',
        'hourlyLabels', 'hourlyData',
        'trainsLabels', 'trainsData',
        'stationsLabels', 'stationsData'
    ));
}
    
    public function sendNotification(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'user_type' => 'required|in:all,active,new',
            'send_push' => 'boolean'
        ]);
        
        // Get users based on type
        $query = User::query();
        
        if ($request->user_type === 'active') {
            $query->whereHas('journeys', function($q) {
                $q->where('status', 'active');
            });
        } elseif ($request->user_type === 'new') {
            $query->where('created_at', '>=', Carbon::now()->subDays(7));
        }
        
        $users = $query->get();
        
        // Store notification in database
        foreach ($users as $user) {
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'message' => $request->message,
                'type' => 'admin',
                'is_read' => false
            ]);
            
            // Send push notification if enabled
            if ($request->send_push && $user->device_token) {
                $this->sendPushNotification($user->device_token, $request->title, $request->message);
            }
        }
        
        return redirect()->back()->with('success', 'Notification sent to ' . $users->count() . ' users');
    }
    
    private function sendPushNotification($deviceToken, $title, $body)
    {
        // Firebase Cloud Messaging
        $firebaseKey = env('FCM_KEY');
        
        $ch = curl_init('https://fcm.googleapis.com/fcm/send');
        $payload = [
            'to' => $deviceToken,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default'
            ],
            'data' => [
                'type' => 'admin_notification'
            ]
        ];
        
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: key=' . $firebaseKey,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
}