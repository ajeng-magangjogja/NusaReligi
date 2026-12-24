<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDestinations = Destination::published()->latest()->take(6)->get();
        $packages = TourPackage::published()->latest()->take(4)->get();
        $whatsapp = Setting::get('whatsapp_number', '6289681198159');
        $provinces = Destination::published()->distinct()->pluck('province')->filter()->sort()->values();
        $islands = Destination::published()->distinct()->pluck('island')->filter()->sort()->values();
        $regions = Destination::published()
            ->selectRaw('island, count(*) as total')
            ->whereNotNull('island')
            ->groupBy('island')
            ->orderBy('island')
            ->get();
        return view('home', compact('featuredDestinations', 'packages', 'whatsapp', 'provinces', 'islands', 'regions'));
    }

    public function about()
    {
        $whatsapp = Setting::get('whatsapp_number', '6289681198159');
        return view('about', compact('whatsapp'));
    }

    public function contact()
    {
        $whatsapp = Setting::get('whatsapp_number', '6289681198159');
        return view('contact', compact('whatsapp'));
    }
}
