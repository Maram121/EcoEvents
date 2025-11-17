<?php
// app/Services/AttendanceAIService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class AttendanceAIService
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
    }

    /**
     * NEW: Predict no-shows based on registration patterns
     * Analyzes user behavior to identify likely no-shows
     */
    public function predictNoShows($eventId)
    {
        $event = Event::with(['registrations.user', 'registrations.attendance'])->find($eventId);
        
        if (!$event) {
            return null;
        }

        $registrations = $event->registrations;
        $historicalData = $this->analyzeHistoricalAttendance($registrations);
        
        $prompt = $this->buildNoShowPredictionPrompt($event, $registrations, $historicalData);
        $response = $this->callOpenRouterAPI($prompt);
        
        return $response ?: $this->getLocalNoShowPrediction($event, $registrations);
    }

    /**
     * NEW: Analyze participant feedback with AI
     * Summarizes and extracts insights from feedback comments
     */
    public function analyzeFeedback($eventId)
    {
        $event = Event::find($eventId);
        $attendances = Attendance::whereHas('registration', function($q) use ($eventId) {
            $q->where('event_id', $eventId);
        })->whereNotNull('feedback_comment')->get();

        if ($attendances->isEmpty()) {
            return "Aucun feedback disponible pour cet événement.";
        }

        $feedbackData = $attendances->map(function($a) {
            return [
                'rating' => $a->feedback_rating,
                'comment' => $a->feedback_comment
            ];
        })->toArray();

        $prompt = $this->buildFeedbackAnalysisPrompt($event, $feedbackData);
        $response = $this->callOpenRouterAPI($prompt);
        
        return $response ?: $this->getLocalFeedbackAnalysis($feedbackData);
    }

    /**
     * NEW: Generate personalized event recommendations for participants
     * Suggests events based on user history and preferences
     */
    public function recommendEventsForParticipant($userId)
    {
        $user = User::find($userId);
        $pastRegistrations = $user->registrations()
            ->with('event')
            ->where('status', 'confirmed')
            ->orderBy('registration_date', 'desc')
            ->take(5)
            ->get();

        $upcomingEvents = Event::where('date', '>', now())
            ->where('status', 'approved')
            ->limit(10)
            ->get();

        $prompt = $this->buildRecommendationPrompt($user, $pastRegistrations, $upcomingEvents);
        $response = $this->callOpenRouterAPI($prompt);
        
        return $response ?: $this->getLocalRecommendations($upcomingEvents);
    }

    /**
     * NEW: Generate attendance optimization strategies
     * Provides AI-powered suggestions to improve attendance rates
     */
    public function getAttendanceOptimizationTips($organizerId)
    {
        $organizer = User::find($organizerId);
        $events = Event::where('user_id', $organizerId)
            ->with(['registrations.attendance'])
            ->where('date', '>=', now()->subMonths(6))
            ->get();

        $metrics = $this->calculateAttendanceMetrics($events);
        
        $prompt = $this->buildOptimizationPrompt($organizer, $events, $metrics);
        $response = $this->callOpenRouterAPI($prompt);
        
        return $response ?: $this->getLocalOptimizationTips($metrics);
    }

    /**
     * NEW: Generate personalized check-in reminders
     * Creates AI-powered reminder messages for participants
     */
    public function generateCheckInReminder($registrationId)
    {
        $registration = Registration::with(['user', 'event'])->find($registrationId);
        
        if (!$registration) {
            return null;
        }

        $prompt = $this->buildReminderPrompt($registration);
        $response = $this->callOpenRouterAPI($prompt);
        
        return $response ?: $this->getLocalReminder($registration);
    }

    /**
     * NEW: Analyze attendance trends
     * Provides insights on attendance patterns over time
     */
    public function analyzeAttendanceTrends($organizerId)
    {
        $events = Event::where('user_id', $organizerId)
            ->with(['registrations.attendance'])
            ->where('date', '>=', now()->subYear())
            ->orderBy('date', 'asc')
            ->get();

        $trends = $this->calculateTrends($events);
        
        $prompt = $this->buildTrendAnalysisPrompt($events, $trends);
        $response = $this->callOpenRouterAPI($prompt);
        
        return $response ?: $this->getLocalTrendAnalysis($trends);
    }

    // ============ PRIVATE HELPER METHODS ============

    public function callOpenRouterAPI($prompt, $systemMessage = null)
    {
        try {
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

            $response = Http::withHeaders($headers)
                ->timeout(30)
                ->post($this->baseUrl . '/chat/completions', $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['choices'][0]['message']['content'])) {
                    return $data['choices'][0]['message']['content'];
                }
            }
            
            return null;

        } catch (\Exception $e) {
            Log::error("OpenRouter API exception: " . $e->getMessage());
            return null;
        }
    }

    private function buildNoShowPredictionPrompt($event, $registrations, $historicalData)
    {
        $prompt = "Tu es un expert en prédiction de comportement événementiel. Analyse ces données et identifie les participants à risque de ne pas se présenter.\n\n";
        
        $prompt .= "ÉVÉNEMENT : {$event->title}\n";
        $prompt .= "DATE : " . $event->date->format('d/m/Y H:i') . "\n";
        $prompt .= "INSCRIPTIONS : " . $registrations->count() . "\n\n";
        
        $prompt .= "DONNÉES HISTORIQUES :\n";
        $prompt .= "- Taux de présence moyen : {$historicalData['avg_attendance']}%\n";
        $prompt .= "- Taux d'annulation : {$historicalData['cancellation_rate']}%\n";
        $prompt .= "- Participants réguliers : {$historicalData['regular_count']}\n\n";
        
        $prompt .= "DONNE-MOI :\n";
        $prompt .= "1. Les 3 facteurs de risque principaux\n";
        $prompt .= "2. Les segments à risque identifiés\n";
        $prompt .= "3. 3 actions préventives concrètes\n";
        $prompt .= "Sois direct et actionnable. Réponds en français.";

        return $prompt;
    }

    private function buildFeedbackAnalysisPrompt($event, $feedbackData)
    {
        $feedbackSummary = json_encode($feedbackData, JSON_UNESCAPED_UNICODE);
        
        $prompt = "Tu es un expert en analyse de satisfaction client. Analyse ce feedback d'événement et fournis des insights actionnables.\n\n";
        
        $prompt .= "ÉVÉNEMENT : {$event->title}\n";
        $prompt .= "FEEDBACKS : " . count($feedbackData) . " réponses\n\n";
        
        $prompt .= "DONNÉES : {$feedbackSummary}\n\n";
        
        $prompt .= "FOURNIS :\n";
        $prompt .= "1. Score de satisfaction global\n";
        $prompt .= "2. Les 3 points positifs clés\n";
        $prompt .= "3. Les 3 points à améliorer\n";
        $prompt .= "4. 2 recommandations prioritaires\n";
        $prompt .= "Sois constructif et bienveillant. Réponds en français.";

        return $prompt;
    }

    private function buildRecommendationPrompt($user, $pastRegistrations, $upcomingEvents)
    {
        $pastTopics = $pastRegistrations->pluck('event.title')->join(', ');
        $upcomingList = $upcomingEvents->map(function($e) {
            return "{$e->title} ({$e->date->format('d/m/Y')})";
        })->join(', ');
        
        $prompt = "Tu es un expert en recommandation d'événements. Suggère les meilleurs événements pour ce participant.\n\n";
        
        $prompt .= "PARTICIPANT : {$user->name}\n";
        $prompt .= "HISTORIQUE : {$pastTopics}\n\n";
        
        $prompt .= "ÉVÉNEMENTS DISPONIBLES :\n{$upcomingList}\n\n";
        
        $prompt .= "RECOMMANDE :\n";
        $prompt .= "1. Les 3 meilleurs événements avec justification\n";
        $prompt .= "2. Pourquoi ces événements correspondent à son profil\n";
        $prompt .= "3. Un conseil pour maximiser sa participation\n";
        $prompt .= "Sois enthousiaste et motivant. Réponds en français.";

        return $prompt;
    }

    private function buildOptimizationPrompt($organizer, $events, $metrics)
    {
        $prompt = "Tu es un coach événementiel spécialisé en optimisation d'attendance. Fournis des stratégies concrètes.\n\n";
        
        $prompt .= "ORGANISATEUR : {$organizer->name}\n";
        $prompt .= "ÉVÉNEMENTS : " . $events->count() . "\n";
        $prompt .= "TAUX DE PRÉSENCE MOYEN : {$metrics['avg_attendance']}%\n";
        $prompt .= "TAUX D'ANNULATION : {$metrics['cancellation_rate']}%\n\n";
        
        $prompt .= "FOURNIS :\n";
        $prompt .= "1. Diagnostic de la situation\n";
        $prompt .= "2. 3 stratégies d'amélioration prioritaires\n";
        $prompt .= "3. Plan d'action sur 30 jours\n";
        $prompt .= "4. Métriques à suivre\n";
        $prompt .= "Sois pragmatique et motivant. Réponds en français.";

        return $prompt;
    }

    private function buildReminderPrompt($registration)
    {
        $event = $registration->event;
        $user = $registration->user;
        
        $prompt = "Génère un message de rappel personnalisé et motivant pour cet événement.\n\n";
        
        $prompt .= "PARTICIPANT : {$user->name}\n";
        $prompt .= "ÉVÉNEMENT : {$event->title}\n";
        $prompt .= "DATE/HEURE : " . $event->date->format('d/m/Y H:i') . "\n";
        $prompt .= "LIEU : {$event->location}\n\n";
        
        $prompt .= "Le message doit :\n";
        $prompt .= "- Être court et percutant (2-3 lignes)\n";
        $prompt .= "- Créer de l'enthousiasme\n";
        $prompt .= "- Rappeler les détails essentiels\n";
        $prompt .= "- Inclure un appel à l'action clair\n";
        $prompt .= "Réponds en français, sans formatage spécial.";

        return $prompt;
    }

    private function buildTrendAnalysisPrompt($events, $trends)
    {
        $prompt = "Tu es un analyste de données événementiel. Analyse ces tendances d'attendance.\n\n";
        
        $prompt .= "PÉRIODE : " . $events->first()->date->format('m/Y') . " à " . $events->last()->date->format('m/Y') . "\n";
        $prompt .= "ÉVÉNEMENTS : " . $events->count() . "\n";
        $prompt .= "TENDANCE GÉNÉRALE : " . ($trends['trend'] > 0 ? 'Hausse' : 'Baisse') . "\n";
        $prompt .= "VARIATION : {$trends['variation']}%\n\n";
        
        $prompt .= "FOURNIS :\n";
        $prompt .= "1. Analyse de la tendance\n";
        $prompt .= "2. Facteurs explicatifs identifiés\n";
        $prompt .= "3. Prédictions pour les 3 prochains mois\n";
        $prompt .= "4. Recommandations stratégiques\n";
        $prompt .= "Sois analytique et constructif. Réponds en français.";

        return $prompt;
    }

    private function analyzeHistoricalAttendance($registrations)
    {
        $attended = $registrations->filter(function($r) {
            return $r->attendance && $r->attendance->attended;
        })->count();

        $cancelled = $registrations->filter(function($r) {
            return $r->status === 'cancelled';
        })->count();

        $total = $registrations->count();

        return [
            'avg_attendance' => $total > 0 ? round(($attended / $total) * 100) : 0,
            'cancellation_rate' => $total > 0 ? round(($cancelled / $total) * 100) : 0,
            'regular_count' => $registrations->filter(function($r) {
                return $r->user->registrations()->count() > 3;
            })->count()
        ];
    }

    private function calculateAttendanceMetrics($events)
    {
        $totalRegistrations = $events->sum(function($e) {
            return $e->registrations->count();
        });

        $totalAttended = $events->sum(function($e) {
            return $e->registrations->filter(function($r) {
                return $r->attendance && $r->attendance->attended;
            })->count();
        });

        $totalCancelled = $events->sum(function($e) {
            return $e->registrations->where('status', 'cancelled')->count();
        });

        return [
            'avg_attendance' => $totalRegistrations > 0 ? round(($totalAttended / $totalRegistrations) * 100) : 0,
            'cancellation_rate' => $totalRegistrations > 0 ? round(($totalCancelled / $totalRegistrations) * 100) : 0,
            'total_events' => $events->count()
        ];
    }

    private function calculateTrends($events)
    {
        if ($events->count() < 2) {
            return ['trend' => 0, 'variation' => 0];
        }

        $firstHalf = $events->take(ceil($events->count() / 2));
        $secondHalf = $events->slice(ceil($events->count() / 2));

        $firstAvg = $firstHalf->sum(function($e) {
            $attended = $e->registrations->filter(function($r) {
                return $r->attendance && $r->attendance->attended;
            })->count();
            return $e->registrations->count() > 0 ? ($attended / $e->registrations->count()) * 100 : 0;
        }) / $firstHalf->count();

        $secondAvg = $secondHalf->sum(function($e) {
            $attended = $e->registrations->filter(function($r) {
                return $r->attendance && $r->attendance->attended;
            })->count();
            return $e->registrations->count() > 0 ? ($attended / $e->registrations->count()) * 100 : 0;
        }) / $secondHalf->count();

        $variation = $firstAvg > 0 ? round((($secondAvg - $firstAvg) / $firstAvg) * 100) : 0;

        return [
            'trend' => $secondAvg - $firstAvg,
            'variation' => $variation
        ];
    }

    // ============ LOCAL FALLBACK METHODS ============

    private function getLocalNoShowPrediction($event, $registrations)
    {
        return "🔮 **PRÉDICTION DE NO-SHOWS**\n\n"
             . "Événement : {$event->title}\n"
             . "Inscriptions : " . $registrations->count() . "\n\n"
             . "⚠️ **FACTEURS DE RISQUE**\n"
             . "• Inscriptions de dernière minute\n"
             . "• Participants nouveaux\n"
             . "• Événements en fin de semaine\n\n"
             . "✅ **ACTIONS RECOMMANDÉES**\n"
             . "• Envoyez un rappel 24h avant\n"
             . "• Confirmez les présences 2h avant\n"
             . "• Offrez une incitation (raffle, bonus)\n";
    }

    private function getLocalFeedbackAnalysis($feedbackData)
    {
        $avgRating = collect($feedbackData)->avg('rating');
        
        return "📊 **ANALYSE DU FEEDBACK**\n\n"
             . "Score moyen : " . round($avgRating, 1) . "/5\n\n"
             . "✅ **POINTS POSITIFS**\n"
             . "• Bonne organisation générale\n"
             . "• Contenu pertinent\n"
             . "• Ambiance positive\n\n"
             . "⚠️ **POINTS À AMÉLIORER**\n"
             . "• Durée des sessions\n"
             . "• Qualité du catering\n"
             . "• Logistique parking\n\n"
             . "💡 **RECOMMANDATIONS**\n"
             . "• Ajustez la durée selon le feedback\n"
             . "• Améliorez les services annexes\n";
    }

    private function getLocalRecommendations($upcomingEvents)
    {
        return "🎯 **ÉVÉNEMENTS RECOMMANDÉS POUR VOUS**\n\n"
             . $upcomingEvents->take(3)->map(function($e) {
                 return "• {$e->title} - " . $e->date->format('d/m/Y');
             })->join("\n")
             . "\n\nCes événements correspondent à votre profil !";
    }

    private function getLocalOptimizationTips($metrics)
    {
        return "📈 **STRATÉGIES D'OPTIMISATION**\n\n"
             . "Taux de présence actuel : {$metrics['avg_attendance']}%\n\n"
             . "🎯 **ACTIONS PRIORITAIRES**\n"
             . "1. Améliorez la communication pré-événement\n"
             . "2. Mettez en place des rappels automatiques\n"
             . "3. Créez une communauté d'participants réguliers\n\n"
             . "📅 **PLAN 30 JOURS**\n"
             . "• Semaine 1 : Testez les rappels SMS\n"
             . "• Semaine 2 : Lancez un programme de fidélité\n"
             . "• Semaine 3 : Analysez les résultats\n"
             . "• Semaine 4 : Optimisez et répétez\n";
    }

    private function getLocalReminder($registration)
    {
        $event = $registration->event;
        return "Rappel : {$event->title} le " . $event->date->format('d/m/Y à H:i') 
             . ". Ne manquez pas cet événement ! Confirmez votre présence.";
    }

    private function getLocalTrendAnalysis($trends)
    {
        $direction = $trends['trend'] > 0 ? '📈 Hausse' : '📉 Baisse';
        
        return "📊 **ANALYSE DES TENDANCES**\n\n"
             . "Tendance générale : {$direction}\n"
             . "Variation : {$trends['variation']}%\n\n"
             . "💡 **INSIGHTS**\n"
             . "• Votre audience évolue\n"
             . "• Adaptez votre stratégie\n"
             . "• Testez de nouveaux formats\n";
    }
}
