<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::with('destinations')->latest()->paginate(15);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $destinations = Destination::published()->orderBy('name')->get();
        return view('admin.packages.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'facilities' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'is_published' => 'nullable',
            'destinations' => 'nullable|array',
            'destinations.*' => 'exists:destinations,id',
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        $data['is_published'] = $request->boolean('is_published', true);
        $destIds = $data['destinations'] ?? [];
        unset($data['destinations']);

        $package = TourPackage::create($data);
        $package->destinations()->sync($destIds);

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit(TourPackage $package)
    {
        $destinations = Destination::published()->orderBy('name')->get();
        $package->load('destinations');
        return view('admin.packages.edit', compact('package', 'destinations'));
    }

    public function update(Request $request, TourPackage $package)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'facilities' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'is_published' => 'nullable',
            'destinations' => 'nullable|array',
            'destinations.*' => 'exists:destinations,id',
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $destIds = $data['destinations'] ?? [];
        unset($data['destinations']);

        $package->update($data);
        $package->destinations()->sync($destIds);

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(TourPackage $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil dihapus.');
    }
}
