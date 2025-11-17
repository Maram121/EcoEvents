<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
  public function index(): View
{
    if (Auth::check()) {
        if (Auth::user()->isAdmin()) {
            $events = Event::with(['user', 'category'])->latest()->paginate(9);
        } elseif (Auth::user()->isOrganizer()) {
            $events = Event::where(function($query) {
                $query->where('user_id', Auth::id())
                      ->orWhere('status', 'published');
            })->with(['user', 'category'])->latest()->paginate(9); // ⬅️ Ajouter 'user'
        } else {
            $events = Event::where('status', 'published')
                ->with(['user', 'category']) // ⬅️ Ajouter 'user'
                ->latest()
                ->paginate(9);
        }
    } else {
        $events = Event::where('status', 'published')
            ->with(['user', 'category']) // ⬅️ Ajouter 'user'
            ->latest()
            ->paginate(9);
    }
    
    return view('events.index', compact('events'));
}

    public function create(): View
    {
        // Vérifier les permissions
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Seuls les organisateurs peuvent créer des événements.');
        }

        $categories = Category::where('is_active', true)->get();
        return view('events.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Vérifier les permissions
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Accès non autorisé.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        // Assigner l'utilisateur connecté et le statut
        $validated['user_id'] = Auth::id();
        $validated['status'] = Auth::user()->isAdmin() ? 'published' : 'pending';

        // Création de l'événement
        Event::create($validated);

        $message = Auth::user()->isAdmin() 
            ? 'Événement créé et publié avec succès!' 
            : 'Événement créé avec succès! Il est en attente de validation par un administrateur.';

        return redirect()->route('events.index')
            ->with('success', $message);
    }

    public function show(Event $event): View
    {
        // Vérifier les permissions de visualisation
        if ($event->status !== 'published') {
            if (!Auth::check() || 
                (Auth::id() !== $event->user_id && !Auth::user()->isAdmin())) {
                abort(403, 'Cet événement n\'est pas accessible.');
            }
        }

        return view('events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        // Vérifier les permissions de modification
        if (!Auth::check() || 
            (Auth::id() !== $event->user_id && !Auth::user()->isAdmin())) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $categories = Category::where('is_active', true)->get();
        return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        // Vérifier les permissions
        if (!Auth::check() || 
            (Auth::id() !== $event->user_id && !Auth::user()->isAdmin())) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'status' => Auth::user()->isAdmin() ? 'required|in:pending,published,cancelled' : 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        // Si organisateur modifie un événement publié, le remettre en attente
        if (Auth::user()->isOrganizer() && $event->status === 'published') {
            $validated['status'] = 'pending';
        }

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        $message = Auth::user()->isAdmin() 
            ? 'Événement modifié avec succès!' 
            : 'Événement modifié avec succès! Il est en attente de validation.';

        return redirect()->route('events.index')
            ->with('success', $message);
    }

    public function destroy(Event $event): RedirectResponse
    {
        // Vérifier les permissions
        if (!Auth::check() || 
            (Auth::id() !== $event->user_id && !Auth::user()->isAdmin())) {
            abort(403, 'Vous n\'êtes pas autorisé à supprimer cet événement.');
        }

        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Événement supprimé avec succès!');
    }

    public function myEvents(): View
    {
        // Seulement pour organisateurs et admin
        if (!Auth::user()->isOrganizer() && !Auth::user()->isAdmin()) {
            abort(403, 'Accès réservé aux organisateurs.');
        }

        $events = Event::where('user_id', Auth::id())
            ->with('category')
            ->latest()
            ->paginate(9);

        return view('events.my-events', compact('events'));
    }

    // Nouvelle méthode pour gérer les événements en attente (Admin seulement)
    public function pending(): View
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $events = Event::where('status', 'pending')
            ->with(['user', 'category'])
            ->latest()
            ->paginate(9);

        return view('events.pending', compact('events'));
    }

    // Action pour valider un événement (Admin seulement)
    public function approve(Event $event): RedirectResponse
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $event->update(['status' => 'published']);

        return redirect()->route('events.pending')
            ->with('success', 'Événement approuvé et publié avec succès!');
    }

public function participants(Event $event): View
{
    // Vérifier que l'utilisateur est l'organisateur ou admin
    if (Auth::id() !== $event->user_id && !Auth::user()->isAdmin()) {
        abort(403, 'Accès non autorisé. Seul l\'organisateur ou un administrateur peut voir les participants.');
    }

    // Charger les inscriptions avec les utilisateurs
    $registrations = $event->registrations()
        ->with('user')
        ->latest()
        ->paginate(10);

    return view('events.participants', compact('event', 'registrations'));
}
}