<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Load states and service categories for the search form (same as SearchController)
        $states = State::query()
            ->where('is_active', true)
            ->with(['districts' => fn($q) => $q->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        $serviceCategories = ServiceCategory::query()
            ->with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('states', 'serviceCategories'));
    }
}
