<?php
// app/Services/EventAICoachService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\Carbon;

class EventAICoachService
{
    private $apiKey;
    private $baseUrl = 'https://api.groq.com/openai/v1';

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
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

            $aiResponse = $this->callGroqAPI($prompt, "Coach événementiel expert");
            
            // Si l'API échoue, utiliser le fallback
            if (str_contains($aiResponse, 'non disponible') || empty($aiResponse)) {
                return $this->getFallbackInsights($organizer, $events, $metrics);
            }

            return $aiResponse;

        } catch (\Exception $e) {
            Log::error("AI Coach Error: " . $e->getMessage());
            return $this->getFallbackInsights($organizer ?? null, $events ?? collect(), $metrics ?? []);
        }
    }

    public function generateEventIdeas($organizerId, $theme = null)
    {
        try {
            $pastEvents = Event::where('user_id', $organizerId)
                ->withCount('registrations')
                ->orderBy('registrations_count', 'desc')
                ->take(5)
                ->get();

            if ($pastEvents->isEmpty()) {
                return $this->getStarterEventIdeas($theme);
            }

            $prompt = $this->buildEventIdeasPrompt($pastEvents, $theme);
            $aiResponse = $this->callGroqAPI($prompt, "Créateur d'événements innovant");

            if (str_contains($aiResponse, 'non disponible') || empty($aiResponse)) {
                return $this->getFallbackEventIdeas($pastEvents, $theme);
            }

            return $aiResponse;

        } catch (\Exception $e) {
            Log::error("Event Ideas Error: " . $e->getMessage());
            return $this->getFallbackEventIdeas($pastEvents ?? collect(), $theme);
        }
    }

    public function predictNextEventSuccess($organizerId, $eventData)
    {
        try {
            $pastPerformance = Event::where('user_id', $organizerId)
                ->withCount('registrations')
                ->get();

            if ($pastPerformance->isEmpty()) {
                return $this->getStarterPrediction($eventData);
            }

            $prompt = $this->buildPredictionPrompt($pastPerformance, $eventData);
            $aiResponse = $this->callGroqAPI($prompt, "Analyste prédictif événementiel");

            if (str_contains($aiResponse, 'non disponible') || empty($aiResponse)) {
                return $this->getFallbackPrediction($pastPerformance, $eventData);
            }

            return $aiResponse;

        } catch (\Exception $e) {
            Log::error("Prediction Error: " . $e->getMessage());
            return $this->getFallbackPrediction($pastPerformance ?? collect(), $eventData);
        }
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

        return [
            'total_events' => $totalEvents,
            'total_participants' => $totalParticipants,
            'total_registrations' => $totalRegistrations,
            'avg_participation' => $avgParticipation,
            'attendance_rate' => $totalRegistrations > 0 ? round(($totalParticipants / $totalRegistrations) * 100, 1) : 0
        ];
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

    private function buildCoachPrompt($organizer, $events, $metrics)
    {
        $bestEvent = $metrics['best_event'];
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate']);

        $prompt = "Tu es un coach événementiel personnel. Analyse cette situation :\n\n";
        $prompt .= "👤 ORGANISATEUR : {$organizer->name}\n";
        $prompt .= "📊 STATISTIQUES :\n";
        $prompt .= "- Événements organisés : {$metrics['total_events']}\n";
        $prompt .= "- Inscriptions totales : {$metrics['total_registrations']}\n";
        $prompt .= "- Participants réels : {$metrics['total_participants']}\n";
        $prompt .= "- Taux de présence : {$metrics['attendance_rate']}% ({$performanceLevel})\n";
        $prompt .= "- Participation moyenne : {$metrics['avg_registrations']} participants/événement\n\n";

        if ($bestEvent) {
            $prompt .= "⭐ MEILLEUR ÉVÉNEMENT :\n";
            $prompt .= "- {$bestEvent->title}\n";
            $prompt .= "- {$bestEvent->registrations->count()} inscriptions\n";
            $prompt .= "- " . $bestEvent->date->format('d/m/Y') . "\n\n";
        }

        $prompt .= "🎯 DONNE-MOI :\n";
        $prompt .= "1. Une analyse courte de ma performance\n";
        $prompt .= "2. 2 points forts\n"; 
        $prompt .= "3. 2 opportunités d'amélioration\n";
        $prompt .= "4. 1 recommandation prioritaire\n";
        $prompt .= "Sois direct, utilise des émojis et sois encourageant !";

        return $prompt;
    }

    private function getFallbackInsights($organizer, $events, $metrics)
    {
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate'] ?? 0);
        $bestEvent = $metrics['best_event'] ?? null;

        $insights = "🎯 **VOTRE COACH IA - ANALYSE INTELLIGENTE**\n\n";
        
        if ($metrics['total_events'] == 0) {
            return $this->getWelcomeAdvice($organizer);
        }

        $insights .= "📊 **VOTRE PERFORMANCE**\n";
        $insights .= "• {$metrics['total_events']} événements organisés\n";
        $insights .= "• {$metrics['total_participants']} participants au total\n";
        $insights .= "• Taux de présence : {$metrics['attendance_rate']}% ({$performanceLevel})\n\n";

        $insights .= "✅ **POINTS FORTS**\n";
        if ($metrics['attendance_rate'] >= 70) {
            $insights .= "• Excellente fidélisation de votre audience\n";
            $insights .= "• Taux de présence remarquable\n";
        } elseif ($metrics['attendance_rate'] >= 50) {
            $insights .= "• Base participante solide\n";
            $insights .= "• Potentiel de croissance identifié\n";
        } else {
            $insights .= "• Expérience en développement\n";
            $insights .= "• Opportunité d'amélioration significative\n";
        }

        $insights .= "\n🚀 **RECOMMANDATIONS**\n";
        if ($metrics['attendance_rate'] < 60) {
            $insights .= "• Envoyez des rappels 48h avant chaque événement\n";
            $insights .= "• Personnalisez vos communications\n";
        } else {
            $insights .= "• Capitalisez sur votre audience fidèle\n";
            $insights .= "• Testez de nouveaux formats d'événements\n";
        }

        $insights .= "\n💡 **CONSEIL PRIORITAIRE**\n";
        $insights .= "Organisez votre prochain événement sur le même modèle que votre meilleur événement !";

        return $insights;
    }

    private function getFallbackEventIdeas($pastEvents, $theme)
    {
        $ideas = "💡 **IDÉES D'ÉVÉNEMENTS INSPIRÉES DE VOS SUCCÈS**\n\n";

        if ($pastEvents->isEmpty()) {
            $ideas .= "🎯 **IDÉES POUR DÉBUTER**\n";
            $ideas .= "1. Workshop Pratique 'Découverte' - Parfait pour attirer de nouveaux participants\n";
            $ideas .= "2. Session Networking Thématique - Excellent pour la fidélisation\n";
            $ideas .= "3. Conférence Interactive - Idéal pour établir votre expertise\n\n";
            $ideas .= "💡 Conseil : Commencez avec des événements courts (2-3h) à prix modéré (15-25€)";
            return $ideas;
        }

        $topEvent = $pastEvents->first();
        $ideas .= "Basé sur votre succès avec '{$topEvent->title}' ({$topEvent->registrations_count} participants) :\n\n";

        $ideas .= "🚀 **3 IDÉES CONCRÈTES**\n";
        $ideas .= "1. Suite Avancée - '{$topEvent->title} : Niveau Expert'\n";
        $ideas .= "2. Workshop Pratique - Application concrète des concepts\n"; 
        $ideas .= "3. Session Q&R Premium - Réponses personnalisées\n\n";

        if ($theme) {
            $ideas .= "Avec le thème '{$theme}', concentrez-vous sur l'aspect pratique et les cas réels !";
        }

        return $ideas;
    }

    private function getFallbackPrediction($pastPerformance, $eventData)
    {
        $avgParticipants = $pastPerformance->avg('registrations_count');
        $maxParticipants = $pastPerformance->max('registrations_count');

        $prediction = "🔮 **PRÉDICTION DE SUCCÈS INTELLIGENTE**\n\n";
        $prediction .= "Pour '{$eventData['title']}' :\n\n";

        $basePrediction = $avgParticipants * 0.8; // Estimation conservatrice
        $optimisticPrediction = $avgParticipants * 1.2; // Estimation optimiste

        $prediction .= "📊 **ESTIMATIONS**\n";
        $prediction .= "• Scénario réaliste : " . round($basePrediction) . " participants\n";
        $prediction .= "• Scénario optimiste : " . round($optimisticPrediction) . " participants\n\n";

        $prediction .= "🎯 **RECOMMANDATIONS**\n";
        if ($eventData['price'] > 50) {
            $prediction .= "• Le prix est élevé - accentuez la valeur perçue\n";
        } else {
            $prediction .= "• Prix attractif - bon potentiel de conversion\n";
        }

        $prediction .= "• Ciblez précisément '{$eventData['audience']}'\n";
        $prediction .= "• Misez sur la communication pré-événement\n";

        return $prediction;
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
        return "👋 **BIENVENUE DANS VOTRE COACH IA, {$organizer->name} !**\n\n"
             . "🎯 **POUR BIEN COMMENCER**\n"
             . "• Créez votre premier événement pour obtenir des conseils personnalisés\n" 
             . "• Les workshops pratiques ont généralement un meilleur taux de participation\n"
             . "• Prix conseillé pour débuter : 15-25€\n\n"
             . "🚀 **NOTRE OBJECTIF**\n"
             . "Vous aider à créer des événements mémorables et à développer votre audience !\n\n"
             . "💡 **IDÉE DU JOUR**\n"
             . "Pourquoi pas un 'Workshop Découverte' sur votre domaine d'expertise ?";
    }

    private function callGroqAPI($prompt, $systemRole)
    {
        try {
            // Vérifier que la clé API existe
            if (empty($this->apiKey)) {
                throw new \Exception('Clé API Groq non configurée');
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(15)->post($this->baseUrl . '/chat/completions', [
                'messages' => [
                    ['role' => 'system', 'content' => "Tu es un {$systemRole}. Réponds en français de manière concise, actionnable et avec des émojis. Sois encourageant et professionnel."],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'model' => 'mixtral-8x7b-32768',
                'temperature' => 0.7,
                'max_tokens' => 1200,
            ]);

            if (!$response->successful()) {
                throw new \Exception('API Groq non disponible');
            }

            $data = $response->json();
            return $data['choices'][0]['message']['content'] ?? 'Analyse générée avec succès';

        } catch (\Exception $e) {
            Log::warning("Groq API temporarily unavailable: " . $e->getMessage());
            return ''; // Retourner vide pour déclencher le fallback
        }
    }
}