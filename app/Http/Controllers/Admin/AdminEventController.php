<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('user')->latest();
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $events = $query->paginate(10);
        
        return view('admin.events.index', compact('events'));
    }
    
    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }
    
    public function approve(Event $event)
    {
        $event->update(['status' => 'published']);
        
        return redirect()->back()
            ->with('success', 'Événement approuvé avec succès!');
    }
    
    public function reject(Request $request, Event $event)
    {
        try {
            $request->validate([
                'rejection_reason' => 'required|string|max:500'
            ]);

            $event->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Événement rejeté avec succès!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur rejet événement: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du rejet: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, Event $event)
    {
        $request->validate([
            'status' => 'required|in:draft,published,cancelled,completed,pending,rejected'
        ]);

        $event->update([
            'status' => $request->status,
            'rejection_reason' => $request->status === 'rejected' ? ($request->reason ?? null) : null
        ]);

        $statusLabels = [
            'draft' => 'brouillon',
            'published' => 'publié',
            'cancelled' => 'annulé', 
            'completed' => 'terminé',
            'pending' => 'en attente',
            'rejected' => 'rejeté'
        ];

        return redirect()->back()
            ->with('success', "Événement marqué comme {$statusLabels[$request->status]} avec succès!");
    }

    public function destroy(Event $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $eventTitle = $event->title;
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', "Événement \"{$eventTitle}\" supprimé avec succès!");
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:draft,published,cancelled,completed,pending,rejected',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'rejection_reason' => 'nullable|string|max:500'
        ]);

        if ($request->hasFile('image')) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Événement modifié avec succès!');
    }
}