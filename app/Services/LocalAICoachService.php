<?php
// app/Services/LocalAICoachService.php
namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Carbon\Carbon;

class LocalAICoachService
{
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
        return $this->generateSmartInsights($organizer, $events, $metrics);
    }

    public function generateEventIdeas($organizerId, $theme = null)
    {
        $pastEvents = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->orderBy('registrations_count', 'desc')
            ->take(3)
            ->get();

        if ($pastEvents->isEmpty()) {
            return $this->getStarterEventIdeas($theme);
        }

        return $this->generateIdeasFromHistory($pastEvents, $theme);
    }

    public function predictNextEventSuccess($organizerId, $eventData)
    {
        $pastPerformance = Event::where('user_id', $organizerId)
            ->withCount('registrations')
            ->get();

        if ($pastPerformance->isEmpty()) {
            return $this->getStarterPrediction($eventData);
        }

        return $this->generatePrediction($pastPerformance, $eventData);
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

        $eventTypes = $events->groupBy('type')->map->count();
        $popularType = $eventTypes->sortDesc()->keys()->first();

        return [
            'total_events' => $totalEvents,
            'total_registrations' => $totalRegistrations,
            'total_participants' => $totalParticipants,
            'attendance_rate' => $totalRegistrations > 0 ? round(($totalParticipants / $totalRegistrations) * 100, 1) : 0,
            'avg_registrations' => $totalEvents > 0 ? round($totalRegistrations / $totalEvents, 1) : 0,
            'recent_events' => $recentEvents,
            'best_event' => $bestEvent,
            'popular_type' => $popularType,
            'event_types' => $eventTypes
        ];
    }

    private function generateSmartInsights($organizer, $events, $metrics)
    {
        $performanceLevel = $this->getPerformanceLevel($metrics['attendance_rate']);
        $growthTrend = $this->getGrowthTrend($events);
        
        $insights = "🎯 **COACH IA - ANALYSE INTELLIGENTE**\n\n";
        
        $insights .= "👋 Bonjour {$organizer->name} !\n\n";
        
        $insights .= "📊 **VOTRE PERFORMANCE**\n";
        $insights .= "• {$metrics['total_events']} événements organisés\n";
        $insights .= "• {$metrics['total_participants']} participants au total\n";
        $insights .= "• Taux de présence : {$metrics['attendance_rate']}% ({$performanceLevel})\n";
        $insights .= "• Moyenne : {$metrics['avg_registrations']} participants/événement\n\n";

        // Points forts basés sur les données réelles
        $insights .= "✅ **VOS POINTS FORTS**\n";
        if ($metrics['attendance_rate'] >= 70) {
            $insights .= "• Excellente fidélisation de votre audience 🎉\n";
            $insights .= "• Taux de présence remarquable\n";
        } elseif ($metrics['attendance_rate'] >= 50) {
            $insights .= "• Base participante solide 👍\n"; 
            $insights .= "• Potentiel de croissance identifié\n";
        } else {
            $insights .= "• Expérience en développement 📈\n";
            $insights .= "• Opportunité d'amélioration significative\n";
        }

        if ($metrics['best_event']) {
            $insights .= "• Votre événement '{$metrics['best_event']->title}' a particulièrement bien fonctionné\n";
        }

        // Recommandations personnalisées
        $insights .= "\n🚀 **RECOMMANDATIONS PERSONNALISÉES**\n";
        
        if ($metrics['recent_events'] > 2) {
            $insights .= "• Capitalisez sur votre récente activité ({$metrics['recent_events']} événements derniers 3 mois)\n";
        }
        
        if ($metrics['attendance_rate'] < 60) {
            $insights .= "• Envoyez des rappels 48h avant chaque événement 📧\n";
            $insights .= "• Personnalisez vos communications\n";
        } else {
            $insights .= "• Testez de nouveaux formats d'événements 🎨\n";
            $insights .= "• Créez un programme de fidélisation\n";
        }

        if ($metrics['popular_type']) {
            $insights .= "• Continuez les événements de type '{$metrics['popular_type']}' (votre spécialité)\n";
        }

        $insights .= "\n💡 **CONSEIL PRIORITAIRE**\n";
        $priorityAdvice = $this->getPriorityAdvice($metrics, $events);
        $insights .= $priorityAdvice;

        return $insights;
    }

    private function generateIdeasFromHistory($pastEvents, $theme)
    {
        $topEvent = $pastEvents->first();
        $totalParticipants = $pastEvents->sum('registrations_count');
        $avgParticipants = round($totalParticipants / $pastEvents->count(), 1);

        $ideas = "💡 **IDÉES INSPIRÉES DE VOS SUCCÈS**\n\n";
        
        $ideas .= "Basé sur votre historique ({$avgParticipants} participants en moyenne) :\n\n";

        $ideas .= "🚀 **3 CONCEPTS CONCRETS**\n";
        
        if ($theme) {
            $ideas .= "1. **Workshop '{$theme}' Avancé** - Pour vos participants réguliers\n";
            $ideas .= "2. **Masterclass {$theme} Pratique** - Cas concrets et exercices\n";
            $ideas .= "3. **Rencontre {$theme} Expert** - Networking et partage d'expérience\n\n";
        } else {
            $ideas .= "1. **Suite de '{$topEvent->title}'** - Niveau avancé\n"; 
            $ideas .= "2. **Workshop Pratique** - Mise en application concrète\n";
            $ideas .= "3. **Session Intensive** - Formation accélérée sur 1 jour\n\n";
        }

        $ideas .= "🎯 **CONSEILS DE MISE EN ŒUVRE**\n";
        $ideas .= "• Prix recommandé : " . ($avgParticipants > 50 ? "35-50€" : "25-35€") . "\n";
        $ideas .= "• Durée idéale : 3-4 heures\n";
        $ideas .= "• Ciblez vos {$avgParticipants} participants habituels\n";

        return $ideas;
    }

    private function generatePrediction($pastPerformance, $eventData)
    {
        $avgParticipants = $pastPerformance->avg('registrations_count');
        $maxParticipants = $pastPerformance->max('registrations_count');
        $minParticipants = $pastPerformance->min('registrations_count');

        $basePrediction = round($avgParticipants * $this->getPriceMultiplier($eventData['price']));
        $optimisticPrediction = round($avgParticipants * 1.3);
        $conservativePrediction = round($avgParticipants * 0.8);

        $successProbability = $this->calculateSuccessProbability($eventData, $avgParticipants);

        $prediction = "🔮 **PRÉDICTION INTELLIGENTE**\n\n";
        $prediction .= "Pour '{$eventData['title']}' :\n\n";

        $prediction .= "📊 **ESTIMATIONS DE PARTICIPATION**\n";
        $prediction .= "• Scénario réaliste : {$basePrediction} participants\n";
        $prediction .= "• Scénario optimiste : {$optimisticPrediction} participants\n"; 
        $prediction .= "• Probabilité de succès : {$successProbability}%\n\n";

        $prediction .= "🎯 **FACTEURS CLÉS**\n";
        $prediction .= "• Type : {$eventData['type']} " . $this->getTypeEmoji($eventData['type']) . "\n";
        $prediction .= "• Prix : {$eventData['price']}€ " . $this->getPriceAdvice($eventData['price']) . "\n";
        $prediction .= "• Audience : {$eventData['audience']}\n\n";

        $prediction .= "💡 **RECOMMANDATIONS STRATÉGIQUES**\n";
        $prediction .= $this->getStrategicRecommendations($eventData, $avgParticipants);

        return $prediction;
    }

    private function getPerformanceLevel($attendanceRate)
    {
        if ($attendanceRate >= 80) return '🎉 Excellent';
        if ($attendanceRate >= 65) return '👍 Très bon';
        if ($attendanceRate >= 50) return '📊 Bon';
        if ($attendanceRate >= 35) return '💡 Moyen';
        return '🚨 À améliorer';
    }

    private function getGrowthTrend($events)
    {
        if ($events->count() < 2) return 'stable';
        
        $recentEvents = $events->where('date', '>=', now()->subMonths(3))->count();
        $olderEvents = $events->where('date', '<', now()->subMonths(3))->count();
        
        if ($recentEvents > $olderEvents) return 'croissant';
        if ($recentEvents < $olderEvents) return 'décroissant';
        return 'stable';
    }

    private function getPriorityAdvice($metrics, $events)
    {
        if ($metrics['total_events'] == 1) {
            return "Reproduisez le succès de votre premier événement avec une version améliorée !";
        }
        
        if ($metrics['attendance_rate'] < 50) {
            return "Améliorez votre communication pré-événement pour booster la présence.";
        }
        
        if ($metrics['recent_events'] >= 3) {
            return "Créez une série d'événements pour fidéliser votre audience.";
        }
        
        return "Testez un nouveau format basé sur vos événements les plus populaires.";
    }

    private function getPriceMultiplier($price)
    {
        if ($price <= 0) return 1.2;      // Gratuit
        if ($price <= 25) return 1.0;     // Prix bas
        if ($price <= 50) return 0.8;     // Prix moyen  
        return 0.6;                       // Prix élevé
    }

    private function calculateSuccessProbability($eventData, $avgParticipants)
    {
        $probability = 70; // Base

        // Ajustements selon le type
        $typeMultipliers = [
            'workshop' => 1.2,
            'formation' => 1.1, 
            'conference' => 1.0,
            'networking' => 0.9
        ];

        $probability *= $typeMultipliers[$eventData['type']] ?? 1.0;

        // Ajustement prix
        if ($eventData['price'] > 75) $probability *= 0.8;
        if ($eventData['price'] <= 25) $probability *= 1.1;

        return min(95, max(30, round($probability)));
    }

    private function getTypeEmoji($type)
    {
        return [
            'workshop' => '🔧',
            'formation' => '🎓', 
            'conference' => '🎤',
            'networking' => '🤝'
        ][$type] ?? '🎯';
    }

    private function getPriceAdvice($price)
    {
        if ($price <= 0) return '(Gratuit - bonne attractivité)';
        if ($price <= 25) return '(Prix attractif)';
        if ($price <= 50) return '(Prix standard)';
        return '(Prix premium - valorisez bien votre offre)';
    }

    private function getStrategicRecommendations($eventData, $avgParticipants)
    {
        $recommendations = "";

        if ($eventData['price'] > 50) {
            $recommendations .= "• Mettez en avant la valeur premium de votre offre\n";
        }

        if (in_array($eventData['type'], ['workshop', 'formation'])) {
            $recommendations .= "• Insistez sur les aspects pratiques et concrets\n";
        }

        $recommendations .= "• Ciblez précisément '{$eventData['audience']}' dans votre communication\n";
        $recommendations .= "• Lancez les inscriptions 3 semaines à l'avance\n";

        return $recommendations;
    }

    private function getWelcomeAdvice($organizer)
    {
        return "👋 **BIENVENUE {$organizer->name} !**\n\n"
             . "🎯 **VOTRE COACH IA EST LÀ POUR VOUS**\n\n"
             . "💡 **POUR BIEN COMMENCER**\n"
             . "• Créez votre premier événement pour des conseils personnalisés\n"
             . "• Les workshops pratiques ont un excellent taux de participation\n"
             . "• Prix recommandé pour débuter : 15-25€\n\n"
             . "🚀 **NOTRE MISSION**\n"
             . "Vous aider à créer des événements mémorables !\n\n"
             . "⭐ **IDÉE DU JOUR**\n"
             . "Pourquoi pas un 'Workshop Découverte' sur votre expertise ?";
    }

    private function getStarterEventIdeas($theme)
    {
        $ideas = "💡 **IDÉES POUR BIEN COMMENCER**\n\n";
        
        $ideas .= "🎯 **3 PREMIERS ÉVÉNEMENTS**\n";
        $ideas .= "1. Workshop Découverte - Parfait pour attirer de nouveaux participants\n";
        $ideas .= "2. Session Pratique - Exercices concrets et interactifs\n"; 
        $ideas .= "3. Rencontre Thématique - Networking et partage d'expérience\n\n";

        if ($theme) {
            $ideas .= "Avec le thème '{$theme}', misez sur l'aspect pratique !\n\n";
        }

        $ideas .= "💡 **CONSEILS DE PRO**\n";
        $ideas .= "• Durée : 2-3 heures maximum\n";
        $ideas .= "• Prix : 15-25€ pour débuter\n";
        $ideas .= "• Communication : Lancez-vous 2 semaines à l'avance";

        return $ideas;
    }

    private function getStarterPrediction($eventData)
    {
        return "🔮 **ANALYSE DE VOTRE PREMIER ÉVÉNEMENT**\n\n"
             . "Pour '{$eventData['title']}' :\n\n"
             . "🎯 **POTENTIEL IDENTIFIÉ**\n"
             . "• Nouveaux organisateurs : entre 15-30 participants en moyenne\n"
             . "• Type '{$eventData['type']}' : bon choix pour débuter\n"
             . "• Prix {$eventData['price']}€ : " . ($eventData['price'] <= 25 ? "très attractif" : "standard") . "\n\n"
             . "💡 **CONSEILS POUR RÉUSSIR**\n"
             . "• Communiquez largement sur les réseaux sociaux\n"
             . "• Proposez un contenu pratique et concret\n"
             . "• Demandez des feedbacks pour vous améliorer\n\n"
             . "🚀 **VOUS ÊTES SUR LA BONNE VOIE !**";
    }
}