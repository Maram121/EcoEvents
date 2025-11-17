<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Afficher la liste de tous les utilisateurs
     */
    public function index()
    {
        $users = User::withCount(['events', 'registrations'])
            ->latest()
            ->paginate(15);

        // Statistiques pour le header
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'organizers' => User::where('role', User::ROLE_ORGANIZER)->count(),
            'participants' => User::where('role', User::ROLE_PARTICIPANT)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Afficher les détails d'un utilisateur
     */
    public function show(User $user)
    {
        // Charger les counts et relations
        $user->loadCount(['events', 'registrations', 'articles', 'resources']);
        
        // Événements créés par l'utilisateur
        $events = $user->events()
            ->with('category')
            ->latest()
            ->paginate(5, ['*'], 'events_page');
            
        // Participations de l'utilisateur
        $registrations = $user->registrations()
            ->with(['event', 'event.category'])
            ->latest()
            ->paginate(5, ['*'], 'registrations_page');

        // Articles créés par l'utilisateur
        $articles = $user->articles()
            ->latest()
            ->paginate(5, ['*'], 'articles_page');

        return view('admin.users.show', compact('user', 'events', 'registrations', 'articles'));
    }

    /**
     * Afficher le formulaire de modification
     */
    public function edit(User $user)
    {
        $roles = [
            User::ROLE_ADMIN => 'Administrateur',
            User::ROLE_ORGANIZER => 'Organisateur', 
            User::ROLE_PARTICIPANT => 'Participant'
        ];

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id)
            ],
            'role' => [
                'required',
                Rule::in([User::ROLE_ADMIN, User::ROLE_ORGANIZER, User::ROLE_PARTICIPANT])
            ],
        ]);

        // Empêcher un utilisateur de se retirer les droits admin
        if ($user->isAdmin() && $validated['role'] !== User::ROLE_ADMIN && $user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas retirer vos propres droits administrateur.');
        }

        $user->update($validated);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Utilisateur mis à jour avec succès!');
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy(User $user)
    {
        // Empêcher la suppression de soi-même
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Vérifier si l'utilisateur a des événements ou participations
        if ($user->events()->exists() || $user->registrations()->exists()) {
            return back()->with('error', 'Impossible de supprimer cet utilisateur car il a des événements ou participations associées.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès!');
    }

    /**
     * Afficher les événements d'un utilisateur
     */
    public function events(User $user)
    {
        $events = $user->events()
            ->with(['category', 'registrations'])
            ->withCount('registrations')
            ->latest()
            ->paginate(10);

        return view('admin.users.events', compact('user', 'events'));
    }

    /**
     * Afficher les participations d'un utilisateur
     */
    public function registrations(User $user)
    {
        $registrations = $user->registrations()
            ->with(['event', 'event.category'])
            ->latest()
            ->paginate(10);

        return view('admin.users.registrations', compact('user', 'registrations'));
    }

    /**
     * Afficher les articles d'un utilisateur
     */
    public function articles(User $user)
    {
        $articles = $user->articles()
            ->latest()
            ->paginate(10);

        return view('admin.users.articles', compact('user', 'articles'));
    }

    /**
     * Activer/désactiver un utilisateur (si vous ajoutez un champ is_active)
     */
    public function toggleStatus(User $user)
    {
        // Si vous ajoutez un champ is_active plus tard
        // $user->update(['is_active' => !$user->is_active]);
        
        return back()->with('success', 'Statut utilisateur mis à jour!');
    }

    /**
     * Recherche d'utilisateurs
     */
    public function search(Request $request)
    {
        $search = $request->input('search');

        $users = User::withCount(['events', 'registrations'])
            ->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }
}