<?php
// app/Services/GeminiCoachService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\Carbon;

class GeminiCoachService
{
    private $apiKey;
    private $baseUrl;
    private $model;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->baseUrl = config('services.gemini.base_url');
        $this->model = config('services.gemini.model', 'gemini-1.5-flash');
        
        Log::info("Gemini Service initialized - Model: " . $this->model);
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
        
        $prompt = $this->buildCoachPrompt($organizer, $events, $metrics);
        $geminiResponse = $this->callGeminiAPI($prompt);
        
        return $geminiResponse ?: $this->getLocalInsights($organizer, $events, $metrics);
    }

    public function generateEventIdeas($organizerId, $theme = null)
    {
        $pastEvents = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(3)
            ->get();

        $prompt = $this->buildEventIdeasPrompt($pastEvents, $theme);
        $geminiResponse = $this->callGeminiAPI($prompt);
        
        return $geminiResponse ?: $this->getLocalEventIdeas($pastEvents, $theme);
    }

    public function predictNextEventSuccess($organizerId, $eventData)
    {
        $pastPerformance = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->get();

        $prompt = $this->buildPredictionPrompt($pastPerformance, $eventData);
        $geminiResponse = $this->callGeminiAPI($prompt);
        
        return $geminiResponse ?: $this->getLocalPrediction($pastPerformance, $eventData);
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

    private function callGeminiAPI($prompt, $systemInstruction = null)
    {
        try {
            Log::info("Calling Gemini API - Model: {$this->model}");
            
            if (empty($this->apiKey)) {
                throw new \Exception('Gemini API key not configured');
            }

            $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1500,
                    'topP' => 0.9,
                ]
            ];

            // Add system instruction if provided
            if ($systemInstruction) {
                $payload['systemInstruction'] = [
                    'parts' => [
                        ['text' => $systemInstruction]
                    ]
                ];
            }

            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($url, $payload);

            Log::info("Gemini HTTP Status: " . $response->status());

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract content from Gemini response
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $content = $data['candidates'][0]['content']['parts'][0]['text'];
                    Log::info("Gemini response received: " . substr($content, 0, 100) . "...");
                    return $content;
                } else {
                    Log::warning("Unexpected Gemini response format", $data);
                    return null;
                }
            } else {
                $errorBody = $response->body();
                Log::warning("Gemini HTTP error: " . $response->status() . " - " . $errorBody);
                return null;
            }

        } catch (\Exception $e) {
            Log::warning("Gemini API unavailable: " . $e->getMessage());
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

    // Fallbacks locaux (keep the same as before)
    private function getLocalInsights($organizer, $events, $metrics)
    {
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate']);
        
        $insights = "🎯 **COACH IA - ANALYSE INTELLIGENTE**\n\n";
        $insights .= "👋 Bonjour {$organizer->name} !\n\n";
        $insights .= "📊 **VOTRE PERFORMANCE**\n";
        $insights .= "• {$metrics['total_events']} événements organisés\n";
        $insights .= "• {$metrics['total_participants']} participants au total\n";
        $insights .= "• Taux de présence : {$metrics['attendance_rate']}% ({$performanceLevel})\n\n";

        $insights .= "✅ **POINTS FORTS**\n";
        if ($metrics['attendance_rate'] >= 70) {
            $insights .= "• Excellente fidélisation de votre audience\n";
            $insights .= "• Taux de présence remarquable\n";
        } else {
            $insights .= "• Expérience en développement\n";
            $insights .= "• Potentiel de croissance identifié\n";
        }

        $insights .= "\n🚀 **RECOMMANDATIONS**\n";
        $insights .= "• Capitalisez sur vos succès passés\n";
        $insights .= "• Testez de nouveaux formats d'événements\n";

        $insights .= "\n💡 **CONSEIL PRIORITAIRE**\n";
        $insights .= "Continuez à créer des événements de qualité !";

        return $insights;
    }

    private function getLocalEventIdeas($pastEvents, $theme)
    {
        $ideas = "💡 **IDÉES D'ÉVÉNEMENTS INSPIRÉES**\n\n";

        if ($pastEvents->isNotEmpty()) {
            $topEvent = $pastEvents->first();
            $ideas .= "Basé sur votre succès avec '{$topEvent->title}' :\n\n";
        }

        $ideas .= "🚀 **3 IDÉES CONCRÈTES**\n";
        $ideas .= "1. Workshop Pratique - Application concrète\n";
        $ideas .= "2. Session Networking - Échanges professionnels\n"; 
        $ideas .= "3. Conférence Interactive - Partage d'expertise\n\n";

        if ($theme) {
            $ideas .= "Thème '{$theme}' : concentrez-vous sur l'aspect pratique !";
        }

        return $ideas;
    }

    private function getLocalPrediction($pastPerformance, $eventData)
    {
        $avgParticipants = $pastPerformance->avg('registrations_count');

        $prediction = "🔮 **PRÉDICTION DE SUCCÈS**\n\n";
        $prediction .= "Pour '{$eventData['title']}' :\n\n";

        $basePrediction = $avgParticipants * 0.8;

        $prediction .= "📊 **ESTIMATION**\n";
        $prediction .= "• Participation estimée : " . round($basePrediction) . " participants\n\n";

        $prediction .= "🎯 **RECOMMANDATIONS**\n";
        $prediction .= "• Communication pré-événement essentielle\n";
        $prediction .= "• Ciblez précisément votre audience\n";
        $prediction .= "• Mettez en avant la valeur de l'événement\n";

        return $prediction;
    }

    private function calculateEventMetrics($events)
    {
        $totalEvents = $events->count();
        $totalRegistrations = $events->sum(function($event) {
            return $event->registrations->count();
        });
        
        $totalParticipants = $events->sum(function($event) {
            return $event->registrations->where('has_attended', true)->count();
        });

        $recentEvents = $events->where('date', '>=', now()->subMonths(3))->count();
        $bestEvent = $events->sortByDesc(function($event) {
            return $event->registrations->count();
        })->first();

        return [
            'total_events' => $totalEvents,
            'total_registrations' => $totalRegistrations,
            'total_participants' => $totalParticipants,
            'attendance_rate' => $totalRegistrations > 0 ? round(($totalParticipants / $totalRegistrations) * 100, 1) : 0,
            'avg_registrations' => $totalEvents > 0 ? round($totalRegistrations / $totalEvents, 1) : 0,
            'recent_events' => $recentEvents,
            'best_event' => $bestEvent
        ];
    }

    private function getPerformanceLevel($attendanceRate)
    {
        return match(true) {
            $attendanceRate >= 80 => '🎉 Excellent',
            $attendanceRate >= 60 => '👍 Bon',
            $attendanceRate >= 40 => '📊 Moyen', 
            default => '💡 À améliorer'
        };
    }

    private function getWelcomeAdvice($organizer)
    {
        return "👋 **BIENVENUE {$organizer->name} !**\n\n"
             . "Votre coach Gemini IA est prêt à vous aider !\n\n"
             . "🎯 **POUR COMMENCER**\n"
             . "• Créez votre premier événement\n"
             . "• Nous analyserons votre performance\n"
             . "• Vous recevrez des conseils personnalisés\n\n"
             . "🚀 **À VOTRE SERVICE !**";
    }

    public function testGeminiConnection()
    {
        try {
            if (empty($this->apiKey)) {
                return [
                    'status' => 'error',
                    'message' => 'Clé API Gemini non configurée',
                    'details' => 'Ajoutez GEMINI_API_KEY dans votre .env'
                ];
            }

            $response = $this->callGeminiAPI("Test de connexion. Réponds uniquement 'OK_GEMINI'.");
            
            if ($response && str_contains($response, 'OK_GEMINI')) {
                return [
                    'status' => 'success',
                    'message' => 'Gemini API fonctionne !',
                    'model' => $this->model,
                    'response' => $response
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Réponse inattendue de Gemini',
                    'response' => $response
                ];
            }

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Gemini non disponible: ' . $e->getMessage()
            ];
        }
    }
}