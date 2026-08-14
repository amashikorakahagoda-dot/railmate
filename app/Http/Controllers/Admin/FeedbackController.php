<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::with(['user', 'journey'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $stats = [
            'total' => Feedback::count(),
            'avg_rating' => Feedback::avg('rating') ?? 0,
            'by_type' => Feedback::select('feedback_type', \DB::raw('count(*) as total'))
                ->groupBy('feedback_type')
                ->get(),
            'by_rating' => Feedback::select('rating', \DB::raw('count(*) as total'))
                ->groupBy('rating')
                ->orderBy('rating', 'desc')
                ->get()
        ];
        
        return view('admin.feedback.index', compact('feedbacks', 'stats'));
    }
    
    public function show($id)
    {
        $feedback = Feedback::with(['user', 'journey.fromStation', 'journey.toStation'])
            ->findOrFail($id);
        return view('admin.feedback.show', compact('feedback'));
    }
    
    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();
        
        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback deleted successfully');
    }
    
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No feedback selected');
        }
        
        Feedback::whereIn('id', $ids)->delete();
        
        return redirect()->back()->with('success', 'Selected feedback deleted successfully');
    }
    
    public function export()
    {
        $feedbacks = Feedback::with(['user', 'journey'])->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="feedback.csv"',
        ];
        
        $callback = function() use ($feedbacks) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User', 'Journey ID', 'Rating', 'Comment', 'Type', 'Date']);
            
            foreach ($feedbacks as $feedback) {
                fputcsv($file, [
                    $feedback->id,
                    $feedback->user->name ?? 'N/A',
                    $feedback->journey_id ?? 'N/A',
                    $feedback->rating,
                    $feedback->comment,
                    $feedback->feedback_type,
                    $feedback->created_at->format('Y-m-d H:i')
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}