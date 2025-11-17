<?php
// app/Http/Controllers/AICoachController.php
namespace App\Http\Controllers;

use App\Services\EventAICoachService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http; // AJOUTER CETTE LIGNE

class AICoachController extends Controller
{
    protected $aiCoach;

    public function __construct(EventAICoachService $aiCoach)
    {
        $this->aiCoach = $aiCoach;
    }

    public function dashboard()
    {
        return view('ai-coach.dashboard');
    }

    public function getCoachInsights()
    {
        try {
            $insights = $this->aiCoach->getAICoachInsights(Auth::id());
            
            return response()->json([
                'success' => true,
                'insights' => $insights,
                'type' => 'coach_insights'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'insights' => $this->aiCoach->getAICoachInsights(Auth::id()), // Fallback intégré
                'error' => $e->getMessage()
            ]);
        }
    }

    public function generateEventIdeas(Request $request)
    {
        try {
            $theme = $request->get('theme');
            $ideas = $this->aiCoach->generateEventIdeas(Auth::id(), $theme);
            
            return response()->json([
                'success' => true,
                'ideas' => $ideas,
                'type' => 'event_ideas'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'ideas' => $this->aiCoach->generateEventIdeas(Auth::id(), $request->get('theme')),
                'error' => $e->getMessage()
            ]);
        }
    }

    public function predictEventSuccess(Request $request)
    {
        try {
            $eventData = $request->validate([
                'title' => 'required|string',
                'type' => 'required|string',
                'price' => 'required|numeric',
                'audience' => 'required|string'
            ]);

            $prediction = $this->aiCoach->predictNextEventSuccess(Auth::id(), $eventData);
            
            return response()->json([
                'success' => true,
                'prediction' => $prediction,
                'type' => 'success_prediction'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'prediction' => $this->aiCoach->predictNextEventSuccess(Auth::id(), $request->all()),
                'error' => $e->getMessage()
            ]);
        }
    }

    // NOUVELLE MÉTHODE POUR LES STATS
    public function getStats()
    {
        try {
            $stats = $this->aiCoach->getOrganizerStats(Auth::id());
            
            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'stats' => [
                    'total_events' => 0,
                    'total_participants' => 0,
                    'total_registrations' => 0,
                    'avg_participation' => 0,
                    'attendance_rate' => 0
                ],
                'error' => $e->getMessage()
            ]);
        }
    }


    // Ajouter cette méthode temporaire dans votre Controller
public function testGroqConnection()
{
    try {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.groq.api_key'),
            'Content-Type' => 'application/json',
        ])->timeout(10)->post('https://api.groq.com/openai/v1/chat/completions', [
            'messages' => [
                [
                    'role' => 'system', 
                    'content' => "Tu es un assistant utile. Réponds en français."
                ],
                [
                    'role' => 'user', 
                    'content' => "Dis-moi simplement 'API Groq fonctionne !'"
                ]
            ],
            'model' => 'mixtral-8x7b-32768',
            'temperature' => 0.7,
            'max_tokens' => 50,
        ]);

        if ($response->successful()) {
            $content = $response->json()['choices'][0]['message']['content'] ?? 'No content';
            return response()->json([
                'status' => 'success',
                'message' => 'API Groq fonctionne !',
                'response' => $content,
                'status_code' => $response->status()
            ]);
        } else {
            return response()->json([
                'status' => 'error', 
                'message' => 'API error: ' . $response->status(),
                'response' => $response->body()
            ], 500);
        }

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Exception: ' . $e->getMessage()
        ], 500);
    }
}



public function getEventRecommendations()
{
    try {
        $userId = Auth::id();
        $recommendations = $this->conciseAIService->getConciseEventRecommendations($userId);
        
        return response()->json([
            'success' => true,
            'recommendations' => $recommendations
        ]);
        
    } catch (\Exception $e) {
        Log::error('AI Recommendations Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'recommendations' => "🎯 **ÉVÉNEMENTS POUR VOUS**\n\nService temporairement indisponible. Revenez plus tard !"
        ]);
    }
}

}