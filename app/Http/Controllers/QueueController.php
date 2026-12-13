<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QueueController extends Controller
{
    // Menampilkan daftar antrean
    public function index()
    {
        $antrean = DB::table('wash_queues')
            ->join('customers', 'wash_queues.customer_id', '=', 'customers.id')
            ->join('packages', 'wash_queues.package_id', '=', 'packages.id')
            ->select(
                'wash_queues.*',
                'customers.nama_pelanggan',
                'customers.no_wa',
                'packages.nama_paket',
                'packages.harga'
            )
            ->orderByDesc('wash_queues.created_at')
            ->get();

        $pelanggan = DB::table('customers')
            ->orderBy('nama_pelanggan')
            ->get();

        $paket = DB::table('packages')
            ->where('is_active', 1)
            ->orderBy('nama_paket')
            ->get();

        return view('admin.antrean', compact(
            'antrean',
            'pelanggan',
            'paket'
        ));
    }

    // Menambahkan antrean
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'package_id' => 'required|exists:packages,id',
            'plat_nomor' => 'required|string|max:20',
            'tanggal_antrean' => 'required|date|after_or_equal:today',
            'waktu_diminta' => 'required',
        ]);

        DB::table('wash_queues')->insert([
            'kode_antrean' => 'ANT-' . date('ymd') . '-' . strtoupper(Str::random(5)),
            'customer_id' => $request->customer_id,
            'package_id' => $request->package_id,
            'plat_nomor' => strtoupper($request->plat_nomor),
            'tanggal_antrean' => $request->tanggal_antrean,
            'waktu_diminta' => $request->waktu_diminta,
            'status' => 'menunggu_konfirmasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.antrean')
            ->with('success', 'Antrean berhasil ditambahkan.');
    }

    // Mengubah status antrean
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu_konfirmasi,dikonfirmasi,menunggu,diproses,selesai,dibatalkan',
        ]);

        $data = [
            'status' => $request->status,
            'updated_at' => now(),
        ];

        if ($request->status === 'diproses') {
            $data['started_at'] = now();
        }

        if ($request->status === 'selesai') {
            $data['finished_at'] = now();
        }

        DB::table('wash_queues')
            ->where('id', $id)
            ->update($data);

        return redirect()->route('admin.antrean')
            ->with('success', 'Status antrean berhasil diperbarui.');
    }
}
