<?php
// app/Http/Controllers/MistralCoachController.php
namespace App\Http\Controllers;

use App\Services\MistralCoachService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MistralCoachController extends Controller
{
    protected $mistralCoach;

    public function __construct(MistralCoachService $mistralCoach)
    {
        $this->mistralCoach = $mistralCoach;
    }

    public function dashboard()
    {
        return view('ai-coach.dashboard');
    }

   // Dans votre contrôleur
public function getCoachInsights()
{
    try {
        $insights = $this->mistralCoach->getAICoachInsights(Auth::id());
        
        return response()->json([
            'success' => true,
            'insights' => $insights,
            'engine' => 'mistral'
        ]);
    } catch (\Exception $e) {
        \Log::error("Coach insights error: " . $e->getMessage());
        
        // Fallback local en cas d'erreur
        $fallbackInsights = $this->generateFallbackInsights(Auth::id());
        
        return response()->json([
            'success' => true,
            'insights' => $fallbackInsights,
            'engine' => 'local',
            'note' => 'Mode local activé'
        ]);
    }
}

private function generateFallbackInsights($organizerId)
{
    $service = new MistralCoachService();
    $organizer = User::find($organizerId);
    $events = Event::where('user_id', $organizerId)->get();
    $metrics = $service->calculateEventMetrics($events);
    
    return $service->getEnhancedLocalInsights($organizer, $events, $metrics);
}

    public function generateEventIdeas(Request $request)
    {
        try {
            $theme = $request->get('theme');
            $ideas = $this->mistralCoach->generateEventIdeas(Auth::id(), $theme);
            
            return response()->json([
                'success' => true,
                'ideas' => $ideas,
                'engine' => 'mistral'
            ]);
        } catch (\Exception $e) {
            \Log::error("Erreur génération idées: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'ideas' => "💡 IDÉES LOCALES :\n• Workshop pratique\n• Session networking\n• Conférence interactive",
                'engine' => 'local'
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

            $prediction = $this->mistralCoach->predictNextEventSuccess(Auth::id(), $eventData);
            
            return response()->json([
                'success' => true,
                'prediction' => $prediction,
                'engine' => 'mistral'
            ]);
        } catch (\Exception $e) {
            \Log::error("Erreur prédiction: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'prediction' => "🔮 PRÉDICTION LOCALE :\nVotre événement a un bon potentiel !",
                'engine' => 'local'
            ]);
        }
    }

    public function getStats()
    {
        try {
            $stats = $this->mistralCoach->getOrganizerStats(Auth::id());
            
            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            \Log::error("Erreur stats: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'stats' => [
                    'total_events' => 0,
                    'total_participants' => 0,
                    'total_registrations' => 0,
                    'avg_participation' => 0,
                    'attendance_rate' => 0
                ]
            ]);
        }
    }

    public function testMistralConnection()
    {
        $result = $this->mistralCoach->testMistralConnection();
        return response()->json($result);
    }
}