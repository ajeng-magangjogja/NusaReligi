<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::published();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('figure_name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('province', 'like', "%{$search}%");
            });
        }

        if ($province = $request->get('province')) {
            $query->where('province', $province);
        }
        if ($island = $request->get('island')) {
            $query->where('island', $island);
        }
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $sort = $request->get('sort', 'name');
        if ($sort === 'province') {
            $query->orderBy('province')->orderBy('name');
        } else {
            $query->orderBy('name');
        }

        $destinations = $query->paginate(12)->withQueryString();

        $provinces = Destination::published()->distinct()->pluck('province')->filter()->sort()->values();
        $islands = Destination::published()->distinct()->pluck('island')->filter()->sort()->values();
        $categories = Destination::published()->distinct()->pluck('category')->filter()->sort()->values();

        return view('destinations.index', compact('destinations', 'provinces', 'islands', 'categories'));
    }

    public function show($slug)
    {
        $destination = Destination::published()->where('slug', $slug)->firstOrFail();
        $nearby = Destination::published()
            ->where('id', '!=', $destination->id)
            ->where('province', $destination->province)
            ->take(4)->get();
        if ($nearby->count() < 4) {
            $extra = Destination::published()
                ->where('id', '!=', $destination->id)
                ->whereNotIn('id', $nearby->pluck('id'))
                ->take(4 - $nearby->count())->get();
            $nearby = $nearby->merge($extra);
        }
        $whatsapp = \App\Models\Setting::get('whatsapp_number', '6289681198159');
        return view('destinations.show', compact('destination', 'nearby', 'whatsapp'));
    }
}
