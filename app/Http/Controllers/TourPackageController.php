<?php

namespace App\Http\Controllers;

use App\Models\TourPackage;
use App\Models\Setting;

class TourPackageController extends Controller
{
    public function index()
    {
        $packages = TourPackage::published()->latest()->paginate(12);
        $whatsapp = Setting::get('whatsapp_number', '6289681198159');
        return view('packages.index', compact('packages', 'whatsapp'));
    }

    public function show($slug)
    {
        $package = TourPackage::published()->where('slug', $slug)->firstOrFail();
        $whatsapp = Setting::get('whatsapp_number', '6289681198159');
        return view('packages.show', compact('package', 'whatsapp'));
    }
}
