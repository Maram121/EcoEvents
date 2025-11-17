<?php
// app/Http/Controllers/API/AttendanceAPIController.php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceAPIController extends Controller
{
    /**
     * Get organizer's events
     */
    public function getMyEvents()
    {
        $events = Event::query()
            ->with(['registrations'])
            ->orderBy('date', 'desc')
            ->get()
            ->map(function($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'date' => $event->date,
                    'location' => $event->location,
                    'registrations_count' => $event->registrations->count(),
                    'checked_in_count' => $event->registrations->filter(function($r) {
                        return $r->attendance && $r->attendance->attended;
                    })->count()
                ];
            });

        return response()->json(['events' => $events]);
    }

    /**
     * Get event details
     */
    public function getEventDetails($eventId)
    {
        $event = Event::with(['registrations.user', 'registrations.attendance'])->findOrFail($eventId);
        
        if ($event->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return response()->json([
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'date' => $event->date,
                'location' => $event->location,
                'registrations_count' => $event->registrations->count(),
                'checked_in_count' => $event->registrations->filter(function($r) {
                    return $r->attendance && $r->attendance->attended;
                })->count()
            ]
        ]);
    }

    /**
     * Search registrations for an event
     */
    // Dans app/Http/Controllers/API/AttendanceAPIController.php
public function searchRegistrations($eventId, Request $request)
{
    $event = Event::with(['registrations.user'])->findOrFail($eventId);
    
    if ($event->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
        abort(403, 'Unauthorized');
    }

    $query = $request->get('q');
    
    \Log::info("🔍 SEARCH DEBUG - Event: {$eventId}, Query: '{$query}'");
    \Log::info("🔍 Event belongs to user: {$event->user_id}, Current user: " . Auth::id());

    // Si query est vide ou "all", retourner toutes les inscriptions
    if (empty($query) || $query === 'all') {
        $registrations = $event->registrations()
            ->with(['user', 'attendance'])
            ->get();
    } else {
        // Recherche avec les termes
        $registrations = $event->registrations()
            ->with(['user', 'attendance'])
            ->where(function($q) use ($query) {
                // Recherche par ID d'inscription
                if (is_numeric($query)) {
                    $q->where('id', $query);
                }
                
                // Recherche par nom ou email d'utilisateur
                $q->orWhereHas('user', function($subQ) use ($query) {
                    $subQ->where('name', 'like', "%{$query}%")
                         ->orWhere('email', 'like', "%{$query}%");
                });
            })
            ->get();
    }

    \Log::info("🔍 Found {$registrations->count()} registrations");

    $formattedRegistrations = $registrations->map(function($reg) {
        return [
            'id' => $reg->id,
            'user' => [
                'id' => $reg->user->id,
                'name' => $reg->user->name,
                'email' => $reg->user->email
            ],
            'status' => $reg->status,
            'has_attended' => $reg->attendance ? $reg->attendance->attended : false,
            'payment_status' => $reg->payment_status,
            'registration_date' => $reg->registration_date
        ];
    });

    return response()->json([
        'success' => true,
        'registrations' => $formattedRegistrations,
        'search_info' => [
            'event_id' => $eventId,
            'event_title' => $event->title,
            'query' => $query,
            'total_registrations' => $registrations->count()
        ]
    ]);
}

    /**
     * Get participant's registrations
     */
    public function getMyRegistrations()
    {
        $registrations = Registration::where('user_id', Auth::id())
            ->with('event')
            ->orderBy('registration_date', 'desc')
            ->get()
            ->map(function($reg) {
                return [
                    'id' => $reg->id,
                    'event' => [
                        'id' => $reg->event->id,
                        'title' => $reg->event->title,
                        'date' => $reg->event->date,
                        'location' => $reg->event->location
                    ],
                    'status' => $reg->status,
                    'registration_date' => $reg->registration_date
                ];
            });

        return response()->json(['registrations' => $registrations]);
    }

    /**
     * Get participant's attendance history
     */
    public function getMyAttendance()
    {
        $attendance = Auth::user()->registrations()
            ->with(['event', 'attendance'])
            ->whereHas('attendance')
            ->get()
            ->map(function($reg) {
                return [
                    'id' => $reg->attendance->id,
                    'event' => [
                        'id' => $reg->event->id,
                        'title' => $reg->event->title,
                        'date' => $reg->event->date
                    ],
                    'attended' => $reg->attendance->attended,
                    'check_in_time' => $reg->attendance->check_in_time,
                    'feedback_rating' => $reg->attendance->feedback_rating
                ];
            });

        return response()->json(['attendance' => $attendance]);
    }

    /**
     * Get organizer statistics
     */
    public function getOrganizerStats()
    {
        $events = Event::where('user_id', Auth::id())
            ->with(['registrations.attendance'])
            ->where('date', '>=', now()->subMonths(1))
            ->get();

        $totalRegistrations = $events->sum(function($e) {
            return $e->registrations->count();
        });

        $totalAttended = $events->sum(function($e) {
            return $e->registrations->filter(function($r) {
                return $r->attendance && $r->attendance->attended;
            })->count();
        });

        $avgFeedback = $events->sum(function($e) {
            return $e->registrations->whereHas('attendance', function($q) {
                $q->whereNotNull('feedback_rating');
            })->avg(function($r) {
                return $r->attendance->feedback_rating ?? 0;
            });
        }) / max($events->count(), 1);

        return response()->json([
            'events_this_month' => $events->count(),
            'attendance_rate' => $totalRegistrations > 0 ? round(($totalAttended / $totalRegistrations) * 100) : 0,
            'total_participants' => $totalAttended,
            'avg_feedback' => round($avgFeedback, 1)
        ]);
    }
}
