<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Menampilkan data pelanggan
    public function index(Request $request)
    {
        $search = $request->search;

        $pelanggan = Customer::when($search, function ($query) use ($search) {
            $query->where('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('no_wa', 'like', "%{$search}%");
        })
        ->latest()
        ->get();

        return view('admin.pelanggan', compact('pelanggan', 'search'));
    }

    // Menyimpan pelanggan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
        ]);

        Customer::create($request->only([
            'nama_pelanggan',
            'no_wa',
            'email',
            'alamat'
        ]));

        return redirect()->route('admin.pelanggan')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    // Mengubah data pelanggan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
        ]);

        $pelanggan = Customer::findOrFail($id);

        $pelanggan->update($request->only([
            'nama_pelanggan',
            'no_wa',
            'email',
            'alamat'
        ]));

        return redirect()->route('admin.pelanggan')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // Menghapus pelanggan
    public function destroy($id)
    {
        $pelanggan = Customer::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('admin.pelanggan')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
