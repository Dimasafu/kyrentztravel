<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::latest()->get();

        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'description' => 'nullable',
            'capacity' => 'required',
            'status' => 'nullable',
            'start_date' => 'nullable',
            'end_date' => 'nullable',
            'image' => 'required|image'
        ]);

        $image = $request->file('image')->store('cars', 'public');

        Car::create([
    'name' => $request->name,
    'price' => $request->price,
    'description' => $request->description,
    'capacity' => $request->capacity,
    'luggage' => $request->luggage,

    'status' => $request->status ?? 'available',

    'start_date' => $request->start_date,
    'end_date' => $request->end_date,

    'image' => $image
]);
        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Mobil berhasil ditambahkan');
    }

    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'description' => 'nullable',
            'capacity' => 'required',
            'luggage' => 'nullable',
            'status' => 'required'
        ]);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'luggage' => $request->luggage,
            'status' => $request->status,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ];

        if ($request->hasFile('image')) {

            $data['image'] = $request
                ->file('image')
                ->store('cars', 'public');
        }

        $car->update($data);

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Mobil berhasil diupdate');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return back()->with('success', 'Mobil berhasil dihapus');
    }
}
