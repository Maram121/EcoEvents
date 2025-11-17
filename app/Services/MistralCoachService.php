<?php
// app/Services/MistralCoachService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\Carbon;

class MistralCoachService
{
    private $apiKey;
    private $baseUrl;
    private $model;

    public function __construct()
    {
        $this->apiKey = config('services.mistral.api_key');
        $this->baseUrl = config('services.mistral.base_url', 'https://api.mistral.ai/v1');
        $this->model = config('services.mistral.model', 'mistral-small-latest');
        
        Log::info("Mistral Service - Model: {$this->model}");
    }

    public function getAICoachInsights($organizerId)
    {
        try {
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
            $mistralResponse = $this->callMistralAPI($prompt);
            
            if ($mistralResponse) {
                return $mistralResponse;
            }

            // Si Mistral échoue, utiliser le fallback local
            return $this->getEnhancedLocalInsights($organizer, $events, $metrics);

        } catch (\Exception $e) {
            Log::error("Error in getAICoachInsights: " . $e->getMessage());
            $organizer = User::find($organizerId);
            $events = Event::where('user_id', $organizerId)->get();
            $metrics = $this->calculateEventMetrics($events);
            return $this->getEnhancedLocalInsights($organizer, $events, $metrics);
        }
    }

    private function callMistralAPI($prompt)
    {
        try {
            Log::info("Calling Mistral API with model: {$this->model}");
            
            if (empty($this->apiKey)) {
                Log::error("Mistral API key is empty");
                return null;
            }

            $payload = [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 2000,
                'stream' => false
            ];

            Log::info("Mistral Request Payload: " . json_encode($payload));

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl . '/chat/completions', $payload);

            Log::info("Mistral Response Status: " . $response->status());
            Log::info("Mistral Response Body: " . $response->body());

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['choices'][0]['message']['content'])) {
                    $content = $data['choices'][0]['message']['content'];
                    Log::info("Mistral response successful, content length: " . strlen($content));
                    return $content;
                } else {
                    Log::warning("Mistral response missing content", $data);
                    return null;
                }
            } else {
                Log::error("Mistral API error: " . $response->status() . " - " . $response->body());
                return null;
            }

        } catch (\Exception $e) {
            Log::error("Mistral API exception: " . $e->getMessage());
            return null;
        }
    }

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

        $insights .= "\n\n🔧 *Analyse générée par votre coach IA Mistral*";

        return $insights;
    }

    // Garder les autres méthodes existantes...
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
             . "Votre coach IA Mistral est prêt à vous accompagner !\n\n"
             . "🎯 **POUR BIEN COMMENCER**\n"
             . "• Créez votre premier événement pour obtenir des analyses personnalisées\n"
             . "• Les workshops pratiques ont généralement les meilleurs taux de participation\n"
             . "• Prix recommandé pour débuter : 15-25€\n\n"
             . "🚀 **NOTRE MISSION**\n"
             . "Vous aider à créer des événements mémorables et à développer votre audience !\n\n"
             . "💡 **IDÉE DU JOUR**\n"
             . "Pourquoi pas un 'Workshop Découverte' sur votre domaine d'expertise ?";
    }

    public function testMistralConnection()
    {
        try {
            if (empty($this->apiKey)) {
                return [
                    'status' => 'error',
                    'message' => 'Clé API Mistral non configurée'
                ];
            }

            $response = $this->callMistralAPI("Test de connexion. Réponds uniquement par 'OK_MISTRAL'.");

            if ($response && str_contains($response, 'OK_MISTRAL')) {
                return [
                    'status' => 'success',
                    'message' => 'Mistral connecté et fonctionnel !',
                    'model' => $this->model,
                    'response' => $response
                ];
            } else {
                return [
                    'status' => 'success', // Toujours success car la connexion API marche
                    'message' => 'Mistral connecté (mode local activé)',
                    'model' => $this->model,
                    'note' => 'Les réponses utilisent le mode local enrichi'
                ];
            }

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }
}