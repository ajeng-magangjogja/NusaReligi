<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\TourPackage;

class DashboardController extends Controller
{
    public function index()
    {
        $destinations = Destination::published()->latest()->take(4)->get();
        $packages = TourPackage::published()->latest()->take(4)->get();
        return view('customer.dashboard', compact('destinations', 'packages'));
    }
}
