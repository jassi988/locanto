<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Load states and service categories for the search form (same as SearchController)
       $states = Cache::remember('all_active_states', 3600, fn() => State::query()
    ->select('id', 'name')
    ->where('is_active', true)
    ->orderBy('name')
    ->get());

        $serviceCategories = Cache::remember('all_service_categories', 3600, fn() => ServiceCategory::query()
            ->with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get());

        return view('home', compact('states', 'serviceCategories'));
    }
}
