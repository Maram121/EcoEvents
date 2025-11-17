<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;

class AdminResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = Resource::with('user')->latest()->paginate(12);
        return view('admin.resources.index', compact('resources'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.resources.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file',
            'category' => 'required|in:image,video,document,other',
            'is_public' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('uploads/resources', 'public');

            $data['file_path'] = $path;
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $data['download_count'] = 0;
        $data['user_id'] = $data['user_id'] ?? auth()->id() ?? 1; // Utilisateur par défaut si pas connecté

        Resource::create($data);

        return redirect()->route('admin.resources.index')->with('success', 'Ressource créée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Resource $resource)
    {
        $resource->load('user');
        return view('admin.resources.show', compact('resource'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Resource $resource)
    {
        return view('admin.resources.edit', compact('resource'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resource $resource)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file',
            'category' => 'required|in:image,video,document,other',
            'is_public' => 'boolean',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // si un nouveau fichier est uploadé
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('uploads/resources', 'public');

            $data['file_path'] = $path;
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $data['user_id'] = $data['user_id'] ?? $resource->user_id ?? auth()->id() ?? 1;

        $resource->update($data);

        return redirect()->route('admin.resources.index')->with('success', 'Ressource mise à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resource $resource)
    {
        $resource->delete();
        return redirect()->route('admin.resources.index')->with('success', 'Ressource supprimée avec succès!');
    }
}