<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index()
    {
        // Ambil semua data obat
        $medicines = Medicine::orderBy('name')->paginate(10);

        // Cari obat yang stoknya di bawah minimum
        $lowStock = $medicines->filter(function ($medicine) {
            return $medicine->stock < $medicine->minimum_stock;
        });

        return view('medicines.index', compact('medicines', 'lowStock'));
    }

    public function create()
    {
        $types = ['Tablet', 'Kapsul', 'Sirup', 'Lainnya'];
        return view('medicines.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255|unique:medicines',
            'type'           => 'nullable|string|max:50',
            'stock'          => 'required|integer|min:0', // stok manual, tidak dari transaksi
            'price'          => 'required|numeric|min:0',
            'minimum_stock'  => 'required|integer|min:0'
        ]);

        Medicine::create($validated);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine added successfully!');
    }

    public function edit(Medicine $medicine)
    {
        $types = ['Tablet', 'Kapsul', 'Sirup', 'Lainnya'];
        return view('medicines.edit', compact('medicine', 'types'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255|unique:medicines,name,' . $medicine->id,
            'type'           => 'nullable|string|max:50',
            'stock'          => 'required|integer|min:0', // stok manual, tidak dari transaksi
            'price'          => 'required|numeric|min:0',
            'minimum_stock'  => 'required|integer|min:0'
        ]);

        $medicine->update($validated);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine updated successfully!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine removed successfully!');
    }
}