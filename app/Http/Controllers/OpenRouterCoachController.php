<?php
// app/Http/Controllers/OpenRouterCoachController.php
namespace App\Http\Controllers;

use App\Services\OpenRouterCoachService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpenRouterCoachController extends Controller
{
    protected $openRouterCoach;

    public function __construct(OpenRouterCoachService $openRouterCoach)
    {
        $this->openRouterCoach = $openRouterCoach;
    }

    public function dashboard()
    {
        return view('ai-coach.dashboard');
    }

    public function getCoachInsights()
    {
        $insights = $this->openRouterCoach->getAICoachInsights(Auth::id());
        
        return response()->json([
            'success' => true,
            'insights' => $insights,
            'engine' => 'openrouter'
        ]);
    }

    public function generateEventIdeas(Request $request)
    {
        $theme = $request->get('theme');
        $ideas = $this->openRouterCoach->generateEventIdeas(Auth::id(), $theme);
        
        return response()->json([
            'success' => true,
            'ideas' => $ideas,
            'engine' => 'openrouter'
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

        $prediction = $this->openRouterCoach->predictNextEventSuccess(Auth::id(), $eventData);
        
        return response()->json([
            'success' => true,
            'prediction' => $prediction,
            'engine' => 'openrouter'
        ]);
    }

    public function getStats()
    {
        $stats = $this->openRouterCoach->getOrganizerStats(Auth::id());
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    public function testOpenRouterConnection()
    {
        $result = $this->openRouterCoach->testOpenRouterConnection();
        return response()->json($result);
    }
}