<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required',
            'duration' => 'nullable',
            'description' => 'nullable',
            'includes' => 'nullable',
            'excludes' => 'nullable',
            'itinerary' => 'nullable',
            'image' => 'required|image'
        ]);

        $image = $request->file('image')->store('packages', 'public');

        Package::create([
            'title' => $request->title,
            'price' => $request->price,
            'duration' => $request->duration,
            'description' => $request->description,
            'includes' => $request->includes,
            'excludes' => $request->excludes,
            'itinerary' => $request->itinerary,
            'image' => $image
        ]);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil ditambahkan');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required',
            'duration' => 'nullable',
            'description' => 'nullable',
            'includes' => 'nullable',
            'excludes' => 'nullable',
            'itinerary' => 'nullable',
        ]);

        $data = [
            'title' => $request->title,
            'price' => $request->price,
            'duration' => $request->duration,
            'description' => $request->description,
            'includes' => $request->includes,
            'excludes' => $request->excludes,
            'itinerary' => $request->itinerary,
        ];

        if ($request->hasFile('image')) {

            $data['image'] = $request
                ->file('image')
                ->store('packages', 'public');
        }

        $package->update($data);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket wisata berhasil diupdate');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return back()->with('success', 'Paket wisata berhasil dihapus');
    }

    public function travelTour()
{
    $packages = Package::latest()->get();

    return view('travel-tour', compact('packages'));
}
}