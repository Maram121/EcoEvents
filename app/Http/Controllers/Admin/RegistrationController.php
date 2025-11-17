<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $paymentStatus = $request->get('payment_status');
        $registrationDate = $request->get('registration_date');

        $registrations = Registration::with(['user', 'event', 'attendance'])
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
            ->when($status, function ($query) use ($status) {
                return $query->where('status', $status);
            })
            ->when($paymentStatus, function ($query) use ($paymentStatus) {
                return $query->where('payment_status', $paymentStatus);
            })
            ->when($registrationDate, function ($query) use ($registrationDate) {
                return $query->whereDate('registration_date', $registrationDate);
            })
            ->latest()
            ->paginate(12);

        return view('admin.registrations.index', compact('registrations'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.registrations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'event_id' => 'required|integer',
            'status' => 'required|in:pending,confirmed,cancelled,rejected,waitlist,checked_in',
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'registration_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        Registration::create($validated);

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Inscription créée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Registration $registration)
    {
        return view('admin.registrations.show', compact('registration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Registration $registration)
    {
        return view('admin.registrations.edit', compact('registration'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'event_id' => 'required|integer',
            'status' => 'required|in:pending,confirmed,cancelled,rejected,waitlist,checked_in',
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'registration_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $registration->update($validated);

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Inscription mise à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
  public function destroy(Request $request, Registration $registration)
    {
        $cascade = $request->get('cascade', false);
        
        try {
            // Delete associated attendance if it exists
            if ($registration->attendance) {
                $registration->attendance->delete();
            }
            
            // Delete the registration
            $registration->delete();

            return redirect()->route('admin.registrations.index')
                ->with('success', 'Inscription et données de présence supprimées avec succès!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

      public function updateStatus(Request $request, Registration $registration)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,cancelled,waitlist'
        ]);

        $registration->update(['status' => $request->status]);

        return response()->json(['success' => true, 'new_status' => $registration->status]);
    }

     public function updatePaymentStatus(Request $request, Registration $registration)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,paid,refunded'
        ]);

        $registration->update(['payment_status' => $request->payment_status]);

        return response()->json(['success' => true, 'new_payment_status' => $registration->payment_status]);
    }
}