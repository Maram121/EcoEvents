<?php
// app/Http/Controllers/OllamaCoachController.php
namespace App\Http\Controllers;

use App\Services\OllamaCoachService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OllamaCoachController extends Controller
{
    protected $ollamaCoach;

    public function __construct(OllamaCoachService $ollamaCoach)
    {
        $this->ollamaCoach = $ollamaCoach;
    }

    public function dashboard()
    {
        return view('ai-coach.dashboard');
    }

    public function getCoachInsights()
    {
        $insights = $this->ollamaCoach->getAICoachInsights(Auth::id());
        
        return response()->json([
            'success' => true,
            'insights' => $insights,
            'engine' => 'ollama'
        ]);
    }

    public function generateEventIdeas(Request $request)
    {
        $theme = $request->get('theme');
        $ideas = $this->ollamaCoach->generateEventIdeas(Auth::id(), $theme);
        
        return response()->json([
            'success' => true,
            'ideas' => $ideas,
            'engine' => 'ollama'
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

        $prediction = $this->ollamaCoach->predictNextEventSuccess(Auth::id(), $eventData);
        
        return response()->json([
            'success' => true,
            'prediction' => $prediction,
            'engine' => 'ollama'
        ]);
    }

    public function getStats()
    {
        $stats = $this->ollamaCoach->getOrganizerStats(Auth::id());
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    // Test de connexion Ollama
    public function testOllamaConnection()
    {
        try {
            $response = Http::timeout(10)->post(config('services.ollama.url') . '/api/generate', [
                'model' => config('services.ollama.default_model'),
                'prompt' => 'Réponds juste "OK"',
                'stream' => false,
            ]);

            if ($response->successful()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Ollama fonctionne !',
                    'model' => config('services.ollama.default_model'),
                    'response' => $response->json()['response'] ?? 'No response'
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Ollama erreur: ' . $response->status()
                ], 500);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ollama non disponible: ' . $e->getMessage()
            ], 500);
        }
    }
}