<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::latest()->paginate(10);
        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        return view('admin.destinations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'figure_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'history' => 'nullable|string',
            'opening_hours' => 'nullable|string',
            'maps_url' => 'nullable|url|max:500',
            'location' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'island' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|file|max:10240',
            'gallery.*' => 'nullable|mimes:jpg,jpeg,png,webp|max:10240',
            'is_published' => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::slug($data['name'] ?? 'destination') . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dir = public_path('images/destinations');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file->move($dir, $filename);
            $data['image'] = 'images/destinations/' . $filename;
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            $dir = public_path('images/destinations/gallery');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            foreach ($request->file('gallery') as $file) {
                $filename = Str::slug($data['name'] ?? 'destination') . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($dir, $filename);
                $galleryPaths[] = 'images/destinations/gallery/' . $filename;
            }
        }
        $data['gallery'] = $galleryPaths;

        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        $data['is_published'] = $request->boolean('is_published');

        Destination::create($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'figure_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'history' => 'nullable|string',
            'opening_hours' => 'nullable|string',
            'maps_url' => 'nullable|url|max:500',
            'location' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'island' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'image' => 'nullable|mimes:jpg,jpeg,png,webp|max:10240',
            'gallery.*' => 'nullable|mimes:jpg,jpeg,png,webp|max:10240',
            'is_published' => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::slug($data['name'] ?? $destination->name) . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $dir = public_path('images/destinations');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $destination->deleteImageFile();
            $file->move($dir, $filename);
            $data['image'] = 'images/destinations/' . $filename;
        } else {
            unset($data['image']);
        }

        $galleryPaths = $destination->gallery ?? [];
        if ($request->hasFile('gallery')) {
            $dir = public_path('images/destinations/gallery');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            foreach ($request->file('gallery') as $file) {
                $filename = Str::slug($data['name'] ?? $destination->name) . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move($dir, $filename);
                $galleryPaths[] = 'images/destinations/gallery/' . $filename;
            }
        }
        $data['gallery'] = $galleryPaths;

        $data['is_published'] = $request->boolean('is_published');
        $destination->update($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function destroy(Destination $destination)
    {
        $destination->deleteImageFile();
        $destination->deleteGalleryFiles();
        $destination->delete();
        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil dihapus.');
    }
}