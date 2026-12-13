<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    // Menampilkan data paket
    public function index(Request $request)
    {
        $query = Package::query();

        if ($request->filled('search')) {
            $query->where('nama_paket', 'like', '%' . $request->search . '%');
        }

        $packages = $query->latest()->get();

        return view('admin.paket', compact('packages'));
    }

    // Menyimpan paket baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'estimasi_menit' => 'required|integer|min:1',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Package::create($validated);

        return redirect()->route('admin.paket')
            ->with('success', 'Paket berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Package $package)
    {
        return view('admin.paket-edit', compact('package'));
    }

    // Memperbarui paket
    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'estimasi_menit' => 'required|integer|min:1',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $package->update($validated);

        return redirect()->route('admin.paket')
            ->with('success', 'Paket berhasil diperbarui!');
    }

    // Menghapus paket
    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('admin.paket')
            ->with('success', 'Paket berhasil dihapus!');
    }
}
