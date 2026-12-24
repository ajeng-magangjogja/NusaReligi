<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $destCount = Destination::count();
        $packageCount = TourPackage::count();
        $customerCount = User::where('role', 'customer')->count();
        $recentDestinations = Destination::latest()->take(5)->get();
        $recentCustomers = User::where('role', 'customer')->latest()->take(5)->get();
        return view('admin.dashboard', compact('destCount', 'packageCount', 'customerCount', 'recentDestinations', 'recentCustomers'));
    }
}
