<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index()
    {
        $resources = Resource::all();
        return view('resources.index', compact('resources'));
    }

    public function create()
    {
        return view('resources.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file',
            'category' => 'required|in:image,video,document,other',
            'is_public' => 'boolean',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('uploads/resources', 'public');

            $data['file_path'] = $path;
            $data['file_type'] = $file->getClientMimeType();
            $data['file_size'] = $file->getSize();
        }

        $data['download_count'] = 0;
        $data['user_id'] = auth()->id() ?? 1; // par défaut user 1 si pas de login
// dd($data);

        Resource::create($data);

        return redirect()->route('resources.index')->with('success', 'Resource created successfully');
    }

    public function show(Resource $resource)
    {
        return view('resources.show', compact('resource'));
    }

    public function edit(Resource $resource)
    {
        return view('resources.edit', compact('resource'));
    }

public function update(Request $request, Resource $resource)
{
    $data = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'file' => 'nullable|file',
        'category' => 'required|in:image,video,document,other',
        'is_public' => 'boolean',
    ]);

    // si un nouveau fichier est uploadé
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $path = $file->store('uploads/resources', 'public');

        $data['file_path'] = $path;
        $data['file_type'] = $file->getClientMimeType();
        $data['file_size'] = $file->getSize();
    }

    $resource->update($data);

    return redirect()->route('resources.index')->with('success', 'Resource updated successfully');
}


    public function destroy(Resource $resource)
    {
        $resource->delete();
        return redirect()->route('resources.index')->with('success', 'Resource deleted successfully');
    }
}
