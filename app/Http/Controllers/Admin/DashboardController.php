<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_resources' => Resource::count(),
            'public_resources' => Resource::where('is_public', true)->count(),
            'total_downloads' => Resource::sum('download_count'),
            'total_events' => Event::count(),
            'pending_events' => Event::where('status', 'pending')->count(),
            'approved_events' => Event::where('status', 'published')->count(), 
            'upcoming_events' => Event::where('date', '>=', now())
                ->where('status', 'published') 
                ->count(),
        ];

        $recentResources = Resource::with('user')->latest()->take(5)->get();
        $recentEvents = Event::with('user')->latest()->take(5)->get();
        $pendingEvents = Event::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // AJOUT : Récupération de tous les utilisateurs avec leurs statistiques
        $allUsers = User::withCount([
            'events', 
            'registrations'
        ])->latest()->get();

        return view('admin.dashboard', compact(
            'stats', 
            'recentResources', 
            'recentEvents', 
            'pendingEvents',
            'allUsers' // AJOUT
        ));
    }
}