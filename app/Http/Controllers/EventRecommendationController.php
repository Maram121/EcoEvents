<?php
// app/Http/Controllers/EventRecommendationController.php
namespace App\Http\Controllers;

use App\Services\AttendanceAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventRecommendationController extends Controller
{
    protected $attendanceAI;

    public function __construct(AttendanceAIService $attendanceAI)
    {
        $this->attendanceAI = $attendanceAI;
    }

    /**
     * Get personalized event recommendations for participant
     */

    
    public function getRecommendations()
    {
        $recommendations = $this->attendanceAI->recommendEventsForParticipant(Auth::id());
        
        return response()->json([
            'success' => true,
            'recommendations' => $recommendations
        ]);
    }

    /**
     * Get recommendations as HTML for dashboard display
     */
    public function getRecommendationsView()
    {
        $recommendations = $this->attendanceAI->recommendEventsForParticipant(Auth::id());
        
        return view('recommendations.participant-dashboard', [
            'recommendations' => $recommendations
        ]);
    }
}
