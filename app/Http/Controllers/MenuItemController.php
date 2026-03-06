<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menuItems = MenuItem::with('category')->latest()->paginate(10);

        return response()
            ->view('admin.menu-items.index', compact('menuItems'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.menu-items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * Saves image to storage/app/public/menu/ and stores path (e.g. menu/abc.jpg) in DB.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_available' => ['boolean'],
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (! $file->isValid()) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Invalid image upload. Please try again.']);
            }

            $disk = Storage::disk('public');
            $disk->makeDirectory('menu');

            $path = $file->store('menu', 'public');
            if (! $path || ! $disk->exists($path)) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Image could not be saved. Ensure storage/app/public is writable.']);
            }

            $validated['image'] = $path;
        }

        MenuItem::create($validated);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuItem $menuItem)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.menu-items.edit', compact('menuItem', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     * New images go to storage/app/public/menu/; path (e.g. menu/abc.jpg) saved to DB.
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_available' => ['boolean'],
        ]);

        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (! $file->isValid()) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Invalid image upload. Please try again.']);
            }

            $disk = Storage::disk('public');
            $disk->makeDirectory('menu');

            $path = $file->store('menu', 'public');
            if (! $path || ! $disk->exists($path)) {
                return redirect()->back()->withInput()->withErrors(['image' => 'Image could not be saved. Ensure storage/app/public is writable.']);
            }

            if ($menuItem->image) {
                $disk->delete($menuItem->image);
            }

            $validated['image'] = $path;
        }

        $menuItem->update($validated);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }

        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
