<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Display user's attendance history.
     */
   public function myAttendance(Request $request)
{
    $query = Registration::with(['event', 'attendance'])
        ->where('user_id', auth()->id())
        ->whereIn('status', ['confirmed', 'checked_in', 'cancelled']);

    // Status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Attendance status filter
    if ($request->filled('attendance_status')) {
        if ($request->attendance_status === 'present') {
            $query->whereHas('attendance', function($q) {
                $q->whereNotNull('check_in_time');
            });
        } elseif ($request->attendance_status === 'absent') {
            $query->whereDoesntHave('attendance');
        }
    }

    // Feedback status filter
    if ($request->filled('feedback_status')) {
        if ($request->feedback_status === 'with_feedback') {
            $query->whereHas('attendance', function($q) {
                $q->whereNotNull('feedback_rating');
            });
        } elseif ($request->feedback_status === 'without_feedback') {
            $query->whereHas('attendance', function($q) {
                $q->whereNull('feedback_rating');
            });
        }
    }

    // Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->whereHas('event', function($eventQuery) use ($search) {
                $eventQuery->where('title', 'like', "%{$search}%");
            });
        });
    }

    $registrations = $query->latest()->paginate(10);

    // Calculate statistics
    $presentCount = (clone $query)->whereHas('attendance', function($q) {
        $q->whereNotNull('check_in_time');
    })->count();
    
    $withFeedbackCount = (clone $query)->whereHas('attendance', function($q) {
        $q->whereNotNull('feedback_rating');
    })->count();
    
    $withoutFeedbackCount = (clone $query)->whereHas('attendance', function($q) {
        $q->whereNull('feedback_rating');
    })->count();

    return view('attendances.my-attendance', compact(
        'registrations',
        'presentCount',
        'withFeedbackCount',
        'withoutFeedbackCount'
    ));
}

    /**
     * Submit feedback for an event.
     */
    public function submitFeedback(Request $request, Registration $registration)
    {
        // Verify user owns this registration
        if ($registration->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'feedback_rating' => 'required|integer|min:1|max:5',
            'feedback_comment' => 'nullable|string|max:1000',
        ]);

        $attendance = $registration->attendance;
        if ($attendance && $attendance->attended) {
            $attendance->update([
                'feedback_rating' => $request->feedback_rating,
                'feedback_comment' => $request->feedback_comment,
            ]);

            return redirect()->route('my-attendance')->with('success', 'Thank you for your feedback!');
        }

        return redirect()->back()->with('error', 'Cannot submit feedback for unattended event.');
    }

    /**
     * Display attendance management for organizers
     */
  public function index(Request $request)
    {
        $query = Registration::with(['user', 'event', 'attendance']);

        // Event filter
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Attendance status filter
        if ($request->filled('attendance_status')) {
            if ($request->attendance_status === 'present') {
                $query->whereHas('attendance', function($q) {
                    $q->whereNotNull('check_in_time');
                });
            } elseif ($request->attendance_status === 'absent') {
                $query->whereDoesntHave('attendance');
            } elseif ($request->attendance_status === 'checked_out') {
                $query->whereHas('attendance', function($q) {
                    $q->whereNotNull('check_out_time');
                });
            }
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        $registrations = $query->paginate(20);
        
        // Get events for the filter dropdown
        $events = Event::orderBy('date', 'desc')->get();
        
        // Calculate statistics based on current query (not all registrations)
        $presentCount = (clone $query)->whereHas('attendance', function($q) {
            $q->whereNotNull('check_in_time');
        })->count();
        
        $absentCount = (clone $query)->whereDoesntHave('attendance')->count();

        return view('attendances.organizer-index', compact(
            'registrations', 
            'events', 
            'presentCount', 
            'absentCount'
        ));
    }


// In AttendanceController.php - add this method
public function show(Registration $registration)
{
    if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
        abort(403, 'Unauthorized. Organizer access required.');
    }

    $registration->load(['user', 'event', 'attendance']);
    
    return view('attendances.organizer-show', compact('registration'));
}

    /**
     * Show event-specific attendances
     */
    public function eventAttendances(Event $event)
    {
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Organizer access required.');
        }

        $registrations = Registration::with(['user', 'attendance'])
            ->where('event_id', $event->id)
            ->latest()
            ->paginate(20);

        return view('attendances.event-attendances', compact('registrations', 'event'));
    }

    /**
     * Check-in a participant
     */
  // In your AttendanceController checkIn method
// In AttendanceController.php - update the checkIn method
public function checkIn(Registration $registration)
{
    // Check if registration is confirmed
    if ($registration->status !== 'confirmed') {
        return redirect()->back()->with('error', 'Only confirmed registrations can be checked in.');
    }

    // Check if already checked in
    if ($registration->attendance) {
        return redirect()->back()->with('error', 'Participant already checked in.');
    }

    // Check payment status - if unpaid, automatically update to paid
    if ($registration->payment_status === 'unpaid') {
        $registration->update([
            'payment_status' => 'paid'
        ]);
    }

    // Only allow check-in if payment is paid (either was already paid or just updated)
    if ($registration->payment_status === 'paid') {
        // Create attendance record
        $registration->attendance()->create([
            'attended' => true,
            'check_in_time' => now(),
        ]);

        return redirect()->back()->with('success', 'Participant checked in successfully! Payment status updated to paid.');
    }

    return redirect()->back()->with('error', 'Cannot check in participant. Payment status must be paid.');
}

    /**
     * Check-out a participant
     */
    public function checkOut(Registration $registration)
    {
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Organizer access required.');
        }

        $attendance = $registration->attendance;
        if ($attendance) {
            $attendance->update([
                'check_out_time' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Participant checked out successfully!');
    }

    /**
     * Bulk check-in for multiple participants
     */
  // In AttendanceController.php - update the bulkCheckIn method
public function bulkCheckIn(Request $request)
{
    if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
        abort(403, 'Unauthorized. Organizer access required.');
    }

    $request->validate([
        'registration_ids' => 'required|array',
        'registration_ids.*' => 'exists:registrations,id',
    ]);

    $registrationIds = $request->input('registration_ids');
    $checkedInCount = 0;
    $paymentUpdatedCount = 0;
    
    foreach ($registrationIds as $registrationId) {
        $registration = Registration::find($registrationId);
        
        // Check if registration meets criteria
        if ($registration && 
            $registration->status === 'confirmed' && 
            !$registration->attendance) {
            
            // Update payment status if unpaid
            if ($registration->payment_status === 'unpaid') {
                $registration->update(['payment_status' => 'paid']);
                $paymentUpdatedCount++;
            }
            
            // Only proceed if payment is now paid
            if ($registration->payment_status === 'paid') {
                $registration->attendance()->create([
                    'attended' => true,
                    'check_in_time' => now(),
                ]);
                
                $checkedInCount++;
            }
        }
    }

    $message = $checkedInCount . ' participants checked in successfully!';
    if ($paymentUpdatedCount > 0) {
        $message .= ' ' . $paymentUpdatedCount . ' payment status(es) updated to paid.';
    }

    return redirect()->back()->with('success', $message);
}


}