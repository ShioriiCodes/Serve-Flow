<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    /**
     * Display the public menu page with available items by category.
     */
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->with(['menuItems' => fn ($q) => $q->where('is_available', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        return response()
            ->view('menu.index', compact('categories'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
