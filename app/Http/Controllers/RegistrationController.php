<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Event;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{


    /**
     * Display all registrations for organizers
     */
   public function index(Request $request)
{
    // Only organizers and admins can access
    if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
        abort(403, 'Unauthorized. Organizer access required.');
    }

    $query = Registration::with(['user', 'event', 'attendance']);

    // Event filter
    if ($request->filled('event_id')) {
        $query->where('event_id', $request->event_id);
    }

    // Status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Payment status filter
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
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

    $registrations = $query->latest()->paginate(20);

    // Get events for the filter dropdown
    $events = Event::where('status', 'published')->get();

    // Calculate statistics based on current query (not all registrations)
    $confirmedCount = (clone $query)->where('status', 'confirmed')->count();
    $pendingCount = (clone $query)->where('status', 'pending')->count();
    $paidCount = (clone $query)->where('payment_status', 'paid')->count();

    return view('registrations.organizer-index', compact(
        'registrations', 
        'events', 
        'confirmedCount',
        'pendingCount', 
        'paidCount'
    ));
}

    /**
     * Show registration details for organizers
     */
   public function show(Registration $registration)
{
    // Organizers can view any registration
    if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin() && Auth::id() !== $registration->user_id) {
        abort(403, 'Unauthorized.');
    }

    $registration->load(['user', 'event', 'attendance']);

    // Check if user is organizer/admin to show organizer view, otherwise show participant view
    if (Auth::user()->isOrganizer() || Auth::user()->isAdmin()) {
        return view('registrations.organizer-show', compact('registration'));
    } else {
        return view('registrations.show', compact('registration'));
    }
}

    /**
     * Edit registration for organizers
     */
    public function edit(Registration $registration)
    {
        // Only organizers and admins can edit
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Organizer access required.');
        }

        return view('registrations.organizer-edit', compact('registration'));
    }

    /**
     * Update registration for organizers
     */
    public function update(Request $request, Registration $registration)
    {
        // Only organizers and admins can update
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized. Organizer access required.');
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,waitlist',
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'notes' => 'nullable|string|max:500',
        ]);

        $registration->update($request->only(['status', 'payment_status', 'notes']));

        return redirect()->route('registrations.index')
            ->with('success', 'Registration updated successfully!');
    }

    /**
     * Update registration status via AJAX
     */
    public function updateStatus(Request $request, Registration $registration)
    {
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,waitlist',
        ]);

        $registration->update(['status' => $request->status]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'new_status' => $registration->status]);
        }

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    /**
     * Update payment status via AJAX
     */
    public function updatePaymentStatus(Request $request, Registration $registration)
    {
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'payment_status' => 'required|in:unpaid,paid,refunded',
        ]);

        $registration->update(['payment_status' => $request->payment_status]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'new_payment_status' => $registration->payment_status]);
        }

        return redirect()->back()->with('success', 'Payment status updated successfully!');
    }

  



    public function create(): View
    {
        // Get available events for participants
        $events = Event::where(function($query) {
                $query->where('status', 'published')
                      ->orWhere('status', 'approved');
            })
            ->where('date', '>', now())
            ->where('capacity', '>', 0)
            ->orderBy('date', 'asc')
            ->get(['id', 'title', 'date', 'location', 'capacity']);

        $currentUser = auth()->user();

        return view('registrations.create', compact('events', 'currentUser'));
    }


   

    
 public function myRegistrations(Request $request)
{
    $query = Registration::where('user_id', Auth::id())
        ->with(['event' => function($query) {
            $query->select('id', 'title', 'date', 'location');
        }, 'attendance']);

    // Status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Payment status filter
    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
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

    // Search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->whereHas('event', function($eventQuery) use ($search) {
                $eventQuery->where('title', 'like', "%{$search}%");
            });
        });
    }

    $registrations = $query->latest('registration_date')->paginate(20);

    // Calculate statistics based on current query
    $confirmedCount = (clone $query)->where('status', 'confirmed')->count();
    $paidCount = (clone $query)->where('payment_status', 'paid')->count();
    $presentCount = (clone $query)->whereHas('attendance', function($q) {
        $q->whereNotNull('check_in_time');
    })->count();

    return view('registrations.my-registrations', compact(
        'registrations',
        'confirmedCount',
        'paidCount',
        'presentCount'
    ));
}

public function store(Request $request)
{
    $request->validate([
        'event_id' => 'required|exists:events,id',
        'notes' => 'nullable|string|max:500',
    ]);

    // Check if already registered
    $existingRegistration = Registration::where('user_id', Auth::id())
        ->where('event_id', $request->event_id)
        ->first();

    if ($existingRegistration) {
        return redirect()->back()->with('error', 'You are already registered for this event.');
    }

    Registration::create([
        'user_id' => Auth::id(),
        'event_id' => $request->event_id,
        'notes' => $request->notes,
        'registration_date' => now(), // Use your actual column name
        'status' => 'pending',
        'payment_status' => 'unpaid', // Use your actual payment status values
    ]);

    return redirect()->route('registrations.my-registrations')
        ->with('success', 'Successfully registered for the event!');
}



public function destroy(Registration $registration)
{
    // Check if user owns the registration or is organizer/admin
    if (Auth::id() !== $registration->user_id && !Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
        abort(403, 'Unauthorized.');
    }

    // For participants, update status to cancelled and payment to refunded instead of deleting
    if (Auth::user()->isParticipant() && Auth::id() === $registration->user_id) {
        // Only allow cancellation if not already attended and status is pending/confirmed
        if ($registration->has_attended) {
            return redirect()->back()->with('error', 'Cannot cancel registration after attending the event.');
        }

        if (!in_array($registration->status, ['pending', 'confirmed'])) {
            return redirect()->back()->with('error', 'This registration cannot be cancelled.');
        }

        // Update status to cancelled and payment to refunded
        $registration->update([
            'status' => 'cancelled',
            'payment_status' => 'refunded'
        ]);

        return redirect()->route('registrations.my-registrations')
            ->with('success', 'Inscription annulée avec succès! Le statut a été marqué comme annulé et le paiement remboursé.');
    }

    // For organizers/admins, proceed with actual deletion
    $registration->delete();

    if (Auth::user()->isOrganizer() || Auth::user()->isAdmin()) {
        return redirect()->route('registrations.index')
            ->with('success', 'Registration deleted successfully!');
    }

    return redirect()->route('registrations.my-registrations')
        ->with('success', 'Registration cancelled successfully!');
}



    // ========== ORGANIZER & ADMIN SPECIFIC METHODS ==========

    /**
     * Show participants for a specific event (Organizer & Admin only)
     */
    public function eventParticipants(Event $event): View
    {
        $user = auth()->user();
        
        // Authorization check
        if ($user->isParticipant()) {
            abort(403, 'Accès non autorisé.');
        }
        
        if ($user->isOrganizer() && $event->user_id !== $user->id) {
            abort(403, 'Accès non autorisé.');
        }

        $registrations = $event->registrations()
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('registrations.event-participants', compact('event', 'registrations'));
    }

    /**
     * Quick status update (Organizer & Admin only)
     */
        /**
     * Quick payment status update (Organizer & Admin only)
     */
   
}