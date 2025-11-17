<?php
// app/Http/Controllers/GeminiCoachController.php
namespace App\Http\Controllers;

use App\Services\GeminiCoachService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GeminiCoachController extends Controller
{
    protected $geminiCoach;

    public function __construct(GeminiCoachService $geminiCoach)
    {
        $this->geminiCoach = $geminiCoach;
    }

    public function dashboard()
    {
        return view('ai-coach.dashboard');
    }

    public function getCoachInsights()
    {
        $insights = $this->geminiCoach->getAICoachInsights(Auth::id());
        
        return response()->json([
            'success' => true,
            'insights' => $insights,
            'engine' => 'gemini'
        ]);
    }

    public function generateEventIdeas(Request $request)
    {
        $theme = $request->get('theme');
        $ideas = $this->geminiCoach->generateEventIdeas(Auth::id(), $theme);
        
        return response()->json([
            'success' => true,
            'ideas' => $ideas,
            'engine' => 'gemini'
        ]);
    }

    public function predictEventSuccess(Request $request)
    {
        $eventData = $request->validate([
            'title' => 'required|string',
            'type' => 'required|string',
            'price' => 'required|numeric',
            'audience' => 'required|string'
        ]);

        $prediction = $this->geminiCoach->predictNextEventSuccess(Auth::id(), $eventData);
        
        return response()->json([
            'success' => true,
            'prediction' => $prediction,
            'engine' => 'gemini'
        ]);
    }

    public function getStats()
    {
        $stats = $this->geminiCoach->getOrganizerStats(Auth::id());
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    public function testGeminiConnection()
    {
        $result = $this->geminiCoach->testGeminiConnection();
        return response()->json($result);
    }
}