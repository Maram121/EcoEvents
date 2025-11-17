<?php
// app/Services/OllamaCoachService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\Carbon;

class OllamaCoachService
{
    private $baseUrl;

    public function __construct()
    {
        // URL par défaut d'Ollama - changez si nécessaire
        $this->baseUrl = config('services.ollama.url', 'http://localhost:11434');
        Log::info("Ollama Service initialisé - URL: " . $this->baseUrl);
    }

    public function getAICoachInsights($organizerId)
    {
        $organizer = User::find($organizerId);
        $events = Event::where('user_id', $organizerId)
            ->with(['registrations.attendance'])
            ->where('date', '>=', now()->subYear())
            ->get();

        if ($events->isEmpty()) {
            return $this->getWelcomeAdvice($organizer);
        }

        $metrics = $this->calculateEventMetrics($events);
        
        // Essayer Ollama d'abord, fallback local si échec
        $ollamaResponse = $this->callOllamaAPI($this->buildCoachPrompt($organizer, $events, $metrics));
        
        if ($ollamaResponse) {
            Log::info("Réponse Ollama reçue avec succès");
            return $ollamaResponse;
        }

        Log::info("Ollama non disponible, utilisation du fallback local");
        return $this->getLocalInsights($organizer, $events, $metrics);
    }

    public function generateEventIdeas($organizerId, $theme = null)
    {
        $pastEvents = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(3)
            ->get();

        $prompt = $this->buildEventIdeasPrompt($pastEvents, $theme);
        $ollamaResponse = $this->callOllamaAPI($prompt);
        
        return $ollamaResponse ?: $this->getLocalEventIdeas($pastEvents, $theme);
    }

    public function predictNextEventSuccess($organizerId, $eventData)
    {
        $pastPerformance = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->get();

        $prompt = $this->buildPredictionPrompt($pastPerformance, $eventData);
        $ollamaResponse = $this->callOllamaAPI($prompt);
        
        return $ollamaResponse ?: $this->getLocalPrediction($pastPerformance, $eventData);
    }

    public function getOrganizerStats($organizerId)
    {
        $events = Event::where('user_id', $organizerId)
            ->with(['registrations.attendance'])
            ->where('date', '>=', now()->subYear())
            ->get();

        $totalEvents = $events->count();
        $totalRegistrations = $events->sum(function($event) {
            return $event->registrations->count();
        });
        
        $totalParticipants = $events->sum(function($event) {
            return $event->registrations->where('has_attended', true)->count();
        });

        $avgParticipation = $totalEvents > 0 ? round($totalRegistrations / $totalEvents, 1) : 0;
        $attendanceRate = $totalRegistrations > 0 ? round(($totalParticipants / $totalRegistrations) * 100, 1) : 0;

        return [
            'total_events' => $totalEvents,
            'total_participants' => $totalParticipants,
            'total_registrations' => $totalRegistrations,
            'avg_participation' => $avgParticipation,
            'attendance_rate' => $attendanceRate
        ];
    }

    private function callOllamaAPI($prompt, $model = 'llama2')
    {
        try {
            Log::info("Appel Ollama - Modèle: {$model}");
            
            $response = Http::timeout(30)->post($this->baseUrl . '/api/generate', [
                'model' => $model,
                'prompt' => $prompt,
                'stream' => false,
                'options' => [
                    'temperature' => 0.7,
                    'num_predict' => 1000,
                ]
            ]);

            if ($response->successful()) {
                $content = $response->json()['response'] ?? '';
                Log::info("Ollama réponse reçue: " . substr($content, 0, 100) . "...");
                return $content;
            } else {
                Log::warning("Ollama erreur HTTP: " . $response->status());
                return null;
            }

        } catch (\Exception $e) {
            Log::warning("Ollama non disponible: " . $e->getMessage());
            return null;
        }
    }

    private function buildCoachPrompt($organizer, $events, $metrics)
    {
        $bestEvent = $metrics['best_event'];
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate']);

        $prompt = "Tu es un coach événementiel expert. Analyse cette situation et donne des conseils :\n\n";
        $prompt .= "ORGANISATEUR : {$organizer->name}\n";
        $prompt .= "STATISTIQUES :\n";
        $prompt .= "- Événements organisés : {$metrics['total_events']}\n";
        $prompt .= "- Inscriptions totales : {$metrics['total_registrations']}\n";
        $prompt .= "- Participants réels : {$metrics['total_participants']}\n";
        $prompt .= "- Taux de présence : {$metrics['attendance_rate']}%\n";
        $prompt .= "- Participation moyenne : {$metrics['avg_registrations']} participants/événement\n\n";

        if ($bestEvent) {
            $prompt .= "MEILLEUR ÉVÉNEMENT :\n";
            $prompt .= "- {$bestEvent->title}\n";
            $prompt .= "- {$bestEvent->registrations->count()} inscriptions\n";
            $prompt .= "- " . $bestEvent->date->format('d/m/Y') . "\n\n";
        }

        $prompt .= "DONNE-MOI :\n";
        $prompt .= "1. Une analyse courte de la performance\n";
        $prompt .= "2. 2 points forts\n";
        $prompt .= "3. 2 opportunités d'amélioration\n"; 
        $prompt .= "4. 1 recommandation prioritaire\n\n";
        $prompt .= "Sois direct, utilise des émojis et sois encourageant ! Réponds en français.";

        return $prompt;
    }

    private function buildEventIdeasPrompt($pastEvents, $theme)
    {
        $prompt = "Tu es un créateur d'événements innovant. Génère 3 idées d'événements basées sur cet historique :\n\n";

        if ($pastEvents->isNotEmpty()) {
            $prompt .= "SUCCÈS PASSÉS :\n";
            foreach ($pastEvents as $event) {
                $prompt .= "- {$event->title} ({$event->registrations_count} participants)\n";
            }
            $prompt .= "\n";
        }

        if ($theme) {
            $prompt .= "THÈME DEMANDÉ : {$theme}\n\n";
        }

        $prompt .= "Génère 3 idées concrètes avec :\n";
        $prompt .= "- Titres accrocheurs\n";
        $prompt .= "- Descriptions courtes\n"; 
        $prompt .= "- Conseils de mise en œuvre\n";
        $prompt .= "Utilise des émojis et sois créatif ! Réponds en français.";

        return $prompt;
    }

    private function buildPredictionPrompt($pastPerformance, $eventData)
    {
        $avgParticipants = round($pastPerformance->avg('registrations_count'));
        $maxParticipants = $pastPerformance->max('registrations_count');

        $prompt = "Tu es un analyste prédictif événementiel. Prédit le succès de ce nouvel événement :\n\n";
        
        $prompt .= "HISTORIQUE ORGANISATEUR :\n";
        $prompt .= "- Participation moyenne : {$avgParticipants} participants\n";
        $prompt .= "- Meilleur événement : {$maxParticipants} participants\n\n";
        
        $prompt .= "NOUVEL ÉVÉNEMENT :\n";
        $prompt .= "- Titre : {$eventData['title']}\n";
        $prompt .= "- Type : {$eventData['type']}\n";
        $prompt .= "- Prix : {$eventData['price']}€\n";
        $prompt .= "- Audience : {$eventData['audience']}\n\n";

        $prompt .= "Donne :\n";
        $prompt .= "1. Une estimation de participation\n";
        $prompt .= "2. La probabilité de succès\n";
        $prompt .= "3. 3 recommandations stratégiques\n";
        $prompt .= "Sois réaliste et utilise des émojis. Réponds en français.";

        return $prompt;
    }

    // Fallbacks locaux (mêmes que précédemment)
    private function getLocalInsights($organizer, $events, $metrics)
    {
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate']);
        
        $insights = "🎯 **COACH IA - ANALYSE INTELLIGENTE**\n\n";
        $insights .= "👋 Bonjour {$organizer->name} !\n\n";
        $insights .= "📊 **VOTRE PERFORMANCE**\n";
        $insights .= "• {$metrics['total_events']} événements organisés\n";
        $insights .= "• {$metrics['total_participants']} participants au total\n";
        $insights .= "• Taux de présence : {$metrics['attendance_rate']}% ({$performanceLevel})\n\n";

        // ... (reprendre le code des fallbacks locaux précédents)
        return $insights . "💡 Conseil : Continuez sur votre lancée !";
    }

    private function getLocalEventIdeas($pastEvents, $theme)
    {
        return "💡 **IDÉES INTELLIGENTES**\n\nBasé sur votre historique, voici 3 concepts prometteurs...";
    }

    private function getLocalPrediction($pastPerformance, $eventData)
    {
        return "🔮 **PRÉDICTION LOCALE**\n\nVotre événement '{$eventData['title']}' a un bon potentiel !";
    }

    private function calculateEventMetrics($events)
    {
        // ... (reprendre le code de calcul des métriques précédent)
    }

    private function getPerformanceLevel($attendanceRate)
    {
        // ... (reprendre le code précédent)
    }

    private function getWelcomeAdvice($organizer)
    {
        return "👋 **BIENVENUE {$organizer->name} !**\n\nVotre coach Ollama est prêt à vous aider !";
    }
}