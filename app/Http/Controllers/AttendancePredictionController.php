<?php
// app/Http/Controllers/AttendancePredictionController.php
namespace App\Http\Controllers;

use App\Services\AttendanceAIService;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendancePredictionController extends Controller
{
    protected $attendanceAI;

    public function __construct(AttendanceAIService $attendanceAI)
    {
        $this->attendanceAI = $attendanceAI;
    }


    public function getOptimizationTips()
{
    $tips = $this->attendanceAI->getAttendanceOptimizationTips(Auth::id());
    
    return response()->json([
        'success' => true,
        'tips' => $tips
    ]);
}

// Dans EventRecommendationController.php  
public function getRecommendations()
{
    $recommendations = $this->conciseAI->getConciseEventRecommendations(Auth::id());
    
    return response()->json([
        'success' => true,
        'recommendations' => $recommendations
    ]);
}

    /**
     * Get no-show predictions for an event
     */
    public function predictNoShows($eventId)
    {
        $event = Event::findOrFail($eventId);
        
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $prediction = $this->attendanceAI->predictNoShows($eventId);
        
        return response()->json([
            'success' => true,
            'event_id' => $eventId,
            'prediction' => $prediction
        ]);
    }

    /**
     * Get attendance optimization tips
     */
    // public function getOptimizationTips()
    // {
    //     $tips = $this->attendanceAI->getAttendanceOptimizationTips(Auth::id());
        
    //     return response()->json([
    //         'success' => true,
    //         'tips' => $tips
    //     ]);
    // }

    /**
     * Analyze attendance trends
     */
    public function analyzeTrends()
    {
        $trends = $this->attendanceAI->analyzeAttendanceTrends(Auth::id());
        
        return response()->json([
            'success' => true,
            'trends' => $trends
        ]);
    }

    /**
     * Generate check-in reminder for a participant
     */
    public function generateReminder($registrationId)
    {
        $registration = Registration::findOrFail($registrationId);
        
        if ($registration->event->user_id !== Auth::id() && $registration->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $reminder = $this->attendanceAI->generateCheckInReminder($registrationId);
        
        return response()->json([
            'success' => true,
            'reminder' => $reminder
        ]);
    }

    /**
     * Send automated reminders to all registrations for an event
     */
    public function sendBulkReminders($eventId)
    {
        $event = Event::findOrFail($eventId);
        
        if ($event->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $registrations = $event->registrations()
            ->where('status', 'confirmed')
            ->get();

        $reminders = [];
        foreach ($registrations as $registration) {
            $reminder = $this->attendanceAI->generateCheckInReminder($registration->id);
            $reminders[] = [
                'registration_id' => $registration->id,
                'user_email' => $registration->user->email,
                'reminder' => $reminder
            ];
        }

        // TODO: Integrate with notification system to send emails/SMS
        
        return response()->json([
            'success' => true,
            'reminders_generated' => count($reminders),
            'reminders' => $reminders
        ]);
    }
}
