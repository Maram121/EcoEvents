<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class EventRegistrationController extends Controller
{
public function store(Request $request)
{
    $validated = $request->validate([
        'event_id' => 'required|exists:events,id',
        'notes' => 'nullable|string'
    ]);

    // Vérifier si l'utilisateur est déjà inscrit
    $existingRegistration = Registration::where('user_id', Auth::id())
        ->where('event_id', $validated['event_id'])
        ->first();

    if ($existingRegistration) {
        return redirect()->back()->with('error', 'Vous êtes déjà inscrit à cet événement !');
    }

    // Vérifier si l'événement existe, est publié et charger l'organisateur
    $event = Event::with('user')
        ->where('id', $validated['event_id'])
        ->where('status', 'published')
        ->first();

    if (!$event) {
        return redirect()->back()->with('error', 'Événement non disponible !');
    }

    // Créer l'inscription avec le bon payment_status
    Registration::create([
        'user_id' => Auth::id(),
        'event_id' => $event->id,
        'status' => 'confirmed',
        'payment_status' => 'unpaid',
        'registration_date' => now(),
        'notes' => $validated['notes'] ?? null
    ]);

    $user = Auth::user();

    // Appeler ton workflow n8n via le Webhook
    Http::post('http://localhost:5678/webhook-test/inscription-ecoevents', [
        'userName'       => $user->name,
        'userEmail'      => $user->email,
        'eventName'      => $event->title,
        'eventDate'      => $event->date,
        'organizerEmail' => $event->user->email ?? 'organisateur@example.com',
    ]);

    return redirect()->back()->with('success', 'Inscription réussie !');
}

public function destroy($eventId)
{
    // Vérifier si c'est l'organisateur/admin qui annule ou le participant lui-même
    $registration = Registration::where('event_id', $eventId)
        ->when(!request()->has('user_id'), function($query) {
            // Si pas de user_id dans la requête, c'est le participant qui annule sa propre inscription
            $query->where('user_id', Auth::id());
        })
        ->when(request()->has('user_id'), function($query) {
            // Si user_id présent, c'est l'organisateur/admin qui annule une inscription
            $query->where('user_id', request('user_id'));
        })
        ->first();

    if ($registration) {
        // Vérifier les permissions si c'est un organisateur/admin qui annule
        if (request()->has('user_id')) {
            $event = Event::find($eventId);
            if (Auth::id() !== $event->user_id && !Auth::user()->isAdmin()) {
                abort(403, 'Accès non autorisé.');
            }
        }
        
        $registration->delete();
        return redirect()->back()->with('success', 'Inscription annulée !');
    }

    return redirect()->back()->with('error', 'Inscription non trouvée !');
}

    public function myRegistrations()
    {
        $registrations = Registration::with('event')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('registrations.my-registrations', compact('registrations'));
    }
}