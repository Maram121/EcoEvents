<?php
// app/Services/OpenRouterCoachService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\Carbon;

class OpenRouterCoachService
{
    private $apiKey;
    private $baseUrl;
    private $model;
    private $siteUrl;
    private $siteName;

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.api_key');
        $this->baseUrl = config('services.openrouter.base_url');
        $this->model = config('services.openrouter.model');
        $this->siteUrl = config('services.openrouter.site_url');
        $this->siteName = config('services.openrouter.site_name');
        
        Log::info("OpenRouter Service initialized - Model: " . $this->model);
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
        $openRouterResponse = $this->callOpenRouterAPI($prompt);
        
        return $openRouterResponse ?: $this->getEnhancedLocalInsights($organizer, $events, $metrics);
    }

    public function generateEventIdeas($organizerId, $theme = null)
    {
        $pastEvents = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(3)
            ->get();

        $prompt = $this->buildEventIdeasPrompt($pastEvents, $theme);
        $openRouterResponse = $this->callOpenRouterAPI($prompt);
        
        return $openRouterResponse ?: $this->getLocalEventIdeas($pastEvents, $theme);
    }

    public function predictNextEventSuccess($organizerId, $eventData)
    {
        $pastPerformance = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->get();

        $prompt = $this->buildPredictionPrompt($pastPerformance, $eventData);
        $openRouterResponse = $this->callOpenRouterAPI($prompt);
        
        return $openRouterResponse ?: $this->getLocalPrediction($pastPerformance, $eventData);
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

    private function callOpenRouterAPI($prompt, $systemMessage = null)
    {
        try {
            Log::info("Calling OpenRouter API - Model: {$this->model}");
            
            if (empty($this->apiKey)) {
                throw new \Exception('OpenRouter API key not configured');
            }

            $messages = [];
            
            if ($systemMessage) {
                $messages[] = [
                    'role' => 'system',
                    'content' => $systemMessage
                ];
            }
            
            $messages[] = [
                'role' => 'user',
                'content' => $prompt
            ];

            $payload = [
                'model' => $this->model,
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 2000,
            ];

            $headers = [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'HTTP-Referer' => $this->siteUrl,
                'X-Title' => $this->siteName,
            ];

            Log::info("OpenRouter Request Headers: " . json_encode($headers));
            Log::info("OpenRouter Request Payload: " . json_encode($payload));

            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->post($this->baseUrl . '/chat/completions', $payload);

            Log::info("OpenRouter Response Status: " . $response->status());
            Log::info("OpenRouter Response Body: " . $response->body());

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['choices'][0]['message']['content'])) {
                    $content = $data['choices'][0]['message']['content'];
                    Log::info("OpenRouter response received successfully");
                    return $content;
                } else {
                    Log::warning("Unexpected OpenRouter response format", $data);
                    return null;
                }
            } else {
                $errorBody = $response->body();
                Log::error("OpenRouter HTTP error: " . $response->status() . " - " . $errorBody);
                return null;
            }

        } catch (\Exception $e) {
            Log::error("OpenRouter API exception: " . $e->getMessage());
            return null;
        }
    }

    // Garder toutes les méthodes existantes (buildPrompt, calculateEventMetrics, etc.)
    // Elles restent identiques à celles du service Mistral

    private function buildCoachPrompt($organizer, $events, $metrics)
    {
        $bestEvent = $metrics['best_event'];
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate']);

        $prompt = "Tu es un coach événementiel expert. Analyse cette situation et donne des conseils PRATIQUES et ACTIONNABLES.\n\n";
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

        $prompt .= "DONNE-MOI dans ta réponse :\n";
        $prompt .= "1. Une analyse courte et directe de la performance\n";
        $prompt .= "2. 2 points forts concrets\n";
        $prompt .= "3. 2 opportunités d'amélioration spécifiques\n"; 
        $prompt .= "4. 1 recommandation prioritaire et applicable\n\n";
        $prompt .= "Sois direct, utilise des émojis appropriés et sois encourageant ! Réponds en français et sois concis (max 300 mots).";

        return $prompt;
    }

    private function getEnhancedLocalInsights($organizer, $events, $metrics)
    {
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate']);
        
        $insights = "🎯 **COACH IA - ANALYSE INTELLIGENTE**\n\n";
        $insights .= "👋 Bonjour {$organizer->name} !\n\n";
        
        $insights .= "📊 **VOTRE PERFORMANCE ÉVÉNEMENTIELLE**\n";
        $insights .= "• {$metrics['total_events']} événements organisés\n";
        $insights .= "• {$metrics['total_participants']} participants engagés\n";
        $insights .= "• Taux de présence : {$metrics['attendance_rate']}% ({$performanceLevel})\n";
        $insights .= "• Moyenne : {$metrics['avg_registrations']} participants/événement\n\n";

        if ($metrics['best_event']) {
            $insights .= "⭐ **VOTRE PLUS GRAND SUCCÈS**\n";
            $insights .= "• **{$metrics['best_event']->title}**\n";
            $insights .= "• {$metrics['best_event']->registrations->count()} participants\n\n";
        }

        $insights .= "✅ **POINTS FORTS IDENTIFIÉS**\n";
        if ($metrics['attendance_rate'] >= 75) {
            $insights .= "• 🎯 **Fidélisation exceptionnelle** de votre audience\n";
            $insights .= "• 📈 **Taux de conversion** remarquable\n";
            $insights .= "• 💫 **Expérience participant** de qualité\n";
        } elseif ($metrics['attendance_rate'] >= 50) {
            $insights .= "• 👍 **Base participante** solide et engagée\n";
            $insights .= "• 💼 **Potentiel de croissance** très élevé\n";
            $insights .= "• 🚀 **Dynamique positive** identifiée\n";
        } else {
            $insights .= "• 📚 **Expérience précieuse** acquise\n";
            $insights .= "• 🔍 **Données importantes** collectées\n";
            $insights .= "• 💡 **Marge de progression** significative\n";
        }

        $insights .= "\n🚀 **STRATÉGIES RECOMMANDÉES**\n";
        
        if ($metrics['recent_events'] > 2) {
            $insights .= "• **Capitalisez** sur vos formats performants\n";
            $insights .= "• **Diversifiez** avec 1 nouveau type d'événement/mois\n";
            $insights .= "• **Optimisez** la communication pré-événement\n";
        } else {
            $insights .= "• **Testez** différents formats d'événements\n";
            $insights .= "• **Ciblez** votre audience plus précisément\n";
            $insights .= "• **Mesurez** l'impact de chaque amélioration\n";
        }

        $insights .= "• **Sollicitez** des feedbacks après chaque événement\n";
        $insights .= "• **Analysez** les données de participation\n";

        $insights .= "\n💡 **CONSEIL PRIORITAIRE**\n";
        if ($metrics['best_event']) {
            $insights .= "Organisez une **suite ou version avancée** de votre événement '{$metrics['best_event']->title}' pour capitaliser sur votre succès ! 🎉";
        } else {
            $insights .= "Lancez un **workshop pratique** sur votre domaine d'expertise - format court (2-3h) à prix modéré pour maximiser la participation ! 🚀";
        }

        $insights .= "\n\n🔧 *Analyse générée par votre coach IA OpenRouter*";

        return $insights;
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
             . "Votre coach IA OpenRouter est prêt à vous accompagner !\n\n"
             . "🎯 **POUR BIEN COMMENCER**\n"
             . "• Créez votre premier événement pour obtenir des analyses personnalisées\n"
             . "• Les workshops pratiques ont généralement les meilleurs taux de participation\n"
             . "• Prix recommandé pour débuter : 15-25€\n\n"
             . "🚀 **NOTRE MISSION**\n"
             . "Vous aider à créer des événements mémorables et à développer votre audience !\n\n"
             . "💡 **IDÉE DU JOUR**\n"
             . "Pourquoi pas un 'Workshop Découverte' sur votre domaine d'expertise ?";
    }

    public function testOpenRouterConnection()
    {
        try {
            if (empty($this->apiKey)) {
                return [
                    'status' => 'error',
                    'message' => 'Clé API OpenRouter non configurée',
                    'solution' => 'Ajoutez OPENROUTER_API_KEY dans votre .env'
                ];
            }

            $response = $this->callOpenRouterAPI("Test de connexion. Réponds uniquement 'OK_OPENROUTER'.");

            if ($response && str_contains($response, 'OK_OPENROUTER')) {
                return [
                    'status' => 'success',
                    'message' => 'OpenRouter connecté et fonctionnel !',
                    'model' => $this->model,
                    'response' => $response
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Problème de communication avec OpenRouter',
                    'solution' => 'Vérifiez votre clé API et votre connexion internet'
                ];
            }

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }

    // Méthodes pour les idées d'événements et prédictions (garder les existantes)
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
}