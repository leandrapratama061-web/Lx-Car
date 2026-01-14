<?php

namespace App\Http\Controllers;

use App\Models\Car;

use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = \App\Models\Car::latest()->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name'  => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
            'type'  => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
        ]);

        // B. Upload Gambar
        $imagePath = $request->file('image')->store('cars', 'public');

        // 3. Simpan ke Database
        \App\Models\Car::create([
            'name'        => $request->name,
            'image'       => $imagePath,
            'type'        => $request->type,
            'price'       => $request->price,
            'description' => $request->description,
            'status'      => 'tersedia' // Set default status
        ]);

        return redirect()->route('cars.index')->with('success', 'Data mobil berhasil ditambahkan!');
    }
    public function edit(string $id)
    {
        $car = \App\Models\Car::findOrFail($id);
        return view('cars.edit', compact('car'));
    }

    public function update(\Illuminate\Http\Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $car = \App\Models\Car::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('cars', 'public');
        } else {
            unset($data['image']);
        }

        $car->update($data);

        return redirect()->route('cars.index')->with('success', 'Data mobil berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $car = \App\Models\Car::findOrFail($id);
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Data mobil berhasil dihapus!');
    }
}
