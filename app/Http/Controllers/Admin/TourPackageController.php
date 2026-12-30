<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $destinations = Destination::orderBy('name')->get();
        return view('admin.packages.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|file|max:10240',
            'description' => 'nullable|string',
            'itinerary' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'facilities' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'is_published' => 'nullable',
            'destinations' => 'nullable|array',
            'destinations.*' => 'exists:destinations,id',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        } else {
            // Otomatis pakai gambar default jika tidak upload foto manual
            $data['image'] = 'packages/Paket-Ziarah.default.png';
        }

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
        $destinations = Destination::orderBy('name')->get();
        $package->load('destinations');
        return view('admin.packages.edit', compact('package', 'destinations'));
    }

    public function update(Request $request, TourPackage $package)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|mimes:jpeg,jpg,png,webp|max:10240',
            'description' => 'nullable|string',
            'itinerary' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'facilities' => 'nullable|string',
            'exclusions' => 'nullable|string',
            'is_published' => 'nullable',
            'destinations' => 'nullable|array',
            'destinations.*' => 'exists:destinations,id',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada (kecuali gambar default)
            if ($package->image && $package->image !== 'packages/Paket-Ziarah.default.png' && Storage::disk('public')->exists($package->image)) {
                Storage::disk('public')->delete($package->image);
            }
            $data['image'] = $request->file('image')->store('packages', 'public');
        } elseif (empty($package->image)) {
            // Jika sebelumnya gambar kosong, otomatis isi default
            $data['image'] = 'packages/Paket-Ziarah.default.png';
        }

        $data['is_published'] = $request->boolean('is_published');
        $destIds = $data['destinations'] ?? [];
        unset($data['destinations']);

        $package->update($data);
        $package->destinations()->sync($destIds);

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(TourPackage $package)
    {
        // Jangan hapus file gambar default saat paket dihapus
        if ($package->image && $package->image !== 'packages/Paket-Ziarah.default.png' && Storage::disk('public')->exists($package->image)) {
            Storage::disk('public')->delete($package->image);
        }

        $package->destinations()->detach();
        $package->delete();
        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil dihapus.');
    }
}