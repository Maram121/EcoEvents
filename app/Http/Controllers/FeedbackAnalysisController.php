<?php
// app/Http/Controllers/FeedbackAnalysisController.php
namespace App\Http\Controllers;

use App\Services\AttendanceAIService;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackAnalysisController extends Controller
{
    protected $attendanceAI;

    public function __construct(AttendanceAIService $attendanceAI)
    {
        $this->attendanceAI = $attendanceAI;
    }

    /**
     * Analyze feedback for an event
     */
    public function analyzeFeedback($eventId)
    {
        $event = Event::findOrFail($eventId);
        
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $analysis = $this->attendanceAI->analyzeFeedback($eventId);
        
        return response()->json([
            'success' => true,
            'event_id' => $eventId,
            'analysis' => $analysis
        ]);
    }

    /**
     * Get feedback summary for dashboard
     */
    public function getFeedbackSummary($eventId)
    {
        $event = Event::with(['registrations.attendance'])->findOrFail($eventId);
        
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $feedbackCount = $event->registrations()
            ->whereHas('attendance', function($q) {
                $q->whereNotNull('feedback_rating');
            })->count();

        $avgRating = $event->registrations()
            ->whereHas('attendance', function($q) {
                $q->whereNotNull('feedback_rating');
            })
            ->with('attendance')
            ->get()
            ->avg(function($r) {
                return $r->attendance->feedback_rating ?? 0;
            });

        return response()->json([
            'success' => true,
            'feedback_count' => $feedbackCount,
            'average_rating' => round($avgRating, 1),
            'total_registrations' => $event->registrations->count()
        ]);
    }
}
