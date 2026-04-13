<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('category')->orderBy('category_id')->orderBy('sort_order')->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.packages.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => ['required', 'exists:categories,id'],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'price'         => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
            'features'      => ['nullable', 'string'],
            'is_featured'   => ['boolean'],
            'is_active'     => ['boolean'],
            'sort_order'    => ['integer', 'min:0'],
            'badge_text'    => ['nullable', 'string', 'max:50'],
        ]);

        $validated['slug']       = Str::slug($validated['name'] . '-' . $validated['billing_cycle']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active']  = $request->boolean('is_active');

        // Convert features textarea lines to array
        if (!empty($validated['features'])) {
            $validated['features'] = array_filter(
                array_map('trim', explode("\n", $validated['features']))
            );
        } else {
            $validated['features'] = [];
        }

        Package::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function edit(Package $package)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.packages.edit', compact('package', 'categories'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'category_id'   => ['required', 'exists:categories,id'],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'price'         => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
            'features'      => ['nullable', 'string'],
            'is_featured'   => ['boolean'],
            'is_active'     => ['boolean'],
            'sort_order'    => ['integer', 'min:0'],
            'badge_text'    => ['nullable', 'string', 'max:50'],
        ]);

        $validated['slug']       = Str::slug($validated['name'] . '-' . $validated['billing_cycle']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active']  = $request->boolean('is_active');

        if (!empty($validated['features'])) {
            $validated['features'] = array_filter(
                array_map('trim', explode("\n", $validated['features']))
            );
        } else {
            $validated['features'] = [];
        }

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}
