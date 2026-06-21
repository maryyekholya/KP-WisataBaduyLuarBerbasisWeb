<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::withCount('reservations')->orderByDesc('created_at')->paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'required|string',
            'facilities'      => 'nullable|array',
            'itinerary'       => 'nullable|array',
            'price_per_person'=> 'required|numeric|min:0',
            'min_persons'     => 'required|integer|min:1',
            'max_persons'     => 'required|integer|min:1|gte:min_persons',
            'duration_hours'  => 'required|integer|min:1',
            'category'        => 'required|in:edukasi,petualangan,keluarga,budaya,premium',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'       => 'boolean',
        ]);

        $validated['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('packages', 'public');
        }

        $validated['facilities'] = $request->input('facilities', []);
        $validated['itinerary']  = $request->input('itinerary', []);

        Package::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'description'     => 'required|string',
            'price_per_person'=> 'required|numeric|min:0',
            'min_persons'     => 'required|integer|min:1',
            'max_persons'     => 'required|integer|min:1|gte:min_persons',
            'duration_hours'  => 'required|integer|min:1',
            'category'        => 'required|in:edukasi,petualangan,keluarga,budaya,premium',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'       => 'boolean',
        ]);

        $validated['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }
            $validated['image'] = $request->file('image')->store('packages', 'public');
        }

        $validated['facilities'] = $request->input('facilities', []);
        $validated['itinerary']  = $request->input('itinerary', []);
        $validated['is_active']  = $request->boolean('is_active');

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(Package $package)
    {
        if ($package->reservations()->whereNotIn('status', ['cancelled', 'expired'])->exists()) {
            return back()->with('error', 'Paket tidak dapat dihapus karena masih memiliki reservasi aktif.');
        }

        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }

        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil dihapus.');
    }
}