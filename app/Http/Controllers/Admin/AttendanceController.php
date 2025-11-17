<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Registration;
use App\Models\Event;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display a listing of attendance records.
     */
 public function index(Request $request)
    {
        // Get filter parameters
        $eventId = $request->get('event_id');
        $status = $request->get('status');
        $attendanceStatus = $request->get('attendance_status');
        $search = $request->get('search');
        
        // Get events - FIXED: Use correct status and order
        $events = Event::where('status', 'published') // or 'approved' depending on your setup
            ->orWhere('status', 'approved')
            ->orderBy('date', 'desc')
            ->get(['id', 'title', 'date']);

        // Build the query
        $registrations = Registration::with(['user', 'event', 'attendance'])
            ->when($eventId, function ($query) use ($eventId) {
                return $query->where('event_id', $eventId);
            })
            ->when($status, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($attendanceStatus, function ($query) use ($attendanceStatus) {
                if ($attendanceStatus === 'present') {
                    return $query->has('attendance');
                } elseif ($attendanceStatus === 'absent') {
                    return $query->doesntHave('attendance');
                } elseif ($attendanceStatus === 'checked_out') {
                    return $query->whereHas('attendance', function ($q) {
                        $q->whereNotNull('check_out_time');
                    });
                }
            })
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                                 ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('event', function ($eventQuery) use ($search) {
                        $eventQuery->where('title', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->paginate(20);

        return view('admin.attendances.index', compact(
            'registrations', 
            'events', 
            'eventId', 
            'status',
            'attendanceStatus',
            'search'
        ));
    }

public function statistics($eventId = null)
{
    // USING RELATIONSHIPS FOR STATS
    $query = Registration::with('attendance');
    
    if ($eventId) {
        $query->where('event_id', $eventId);
    }

    $totalRegistrations = $query->count();
    $checkedIn = $query->whereHas('attendance')->count();
    $attendanceRate = $totalRegistrations > 0 ? ($checkedIn / $totalRegistrations) * 100 : 0;

    return view('admin.attendances.statistics', compact(
        'totalRegistrations',
        'checkedIn',
        'attendanceRate',
        'eventId'
    ));
}

    /**
     * Bulk check-in for multiple participants.
     */
    public function bulkCheckIn(Request $request)
    {
        $request->validate([
            'registration_ids' => 'required|array',
            'registration_ids.*' => 'exists:registrations,id',
        ]);

        $registrationIds = $request->input('registration_ids');
        $checkedInCount = 0;
        
        foreach ($registrationIds as $registrationId) {
            $registration = Registration::find($registrationId);
            if ($registration && !$registration->attendance) {
                $registration->attendance()->create([
                    'attended' => true,
                    'check_in_time' => now(),
                ]);
                
                // Update registration status
                $registration->update(['status' => 'checked_in']);
                $checkedInCount++;
            }
        }

        return redirect()->back()->with('success', $checkedInCount . ' participants checked in successfully!');
    }

    /**
     * Check-in a single participant.
     */
    public function checkIn(Registration $registration)
    {
        if (!$registration->attendance) {
            $registration->attendance()->create([
                'attended' => true,
                'check_in_time' => now(),
            ]);
            
            $registration->update(['status' => 'checked_in']);
        }

        return redirect()->back()->with('success', 'Participant checked in successfully!');
    }

    /**
     * Check-out a participant.
     */
    public function checkOut(Registration $registration)
    {
        $attendance = $registration->attendance;
        if ($attendance) {
            $attendance->update([
                'check_out_time' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Participant checked out successfully!');
    }

    /**
     * Update feedback for a participant.
     */
    public function updateFeedback(Request $request, Registration $registration)
    {
        $request->validate([
            'feedback_rating' => 'required|integer|min:1|max:5',
            'feedback_comment' => 'nullable|string|max:1000',
        ]);

        $attendance = $registration->attendance;
        if ($attendance) {
            $attendance->update([
                'feedback_rating' => $request->feedback_rating,
                'feedback_comment' => $request->feedback_comment,
            ]);
        }

        return redirect()->back()->with('success', 'Feedback updated successfully!');
    }


     public function destroy(Request $request, Registration $registration)
    {
        $deleteRegistration = $request->get('delete_registration', false);
        
        try {
            // Delete attendance record
            if ($registration->attendance) {
                $registration->attendance->delete();
            }
            
            // Delete registration if requested
            if ($deleteRegistration) {
                $registration->delete();
                $message = 'Présence et inscription supprimées avec succès!';
            } else {
                $message = 'Données de présence supprimées avec succès!';
            }

            return redirect()->route('admin.attendances.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
   
}