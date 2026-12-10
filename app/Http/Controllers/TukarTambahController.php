<?php

namespace App\Http\Controllers;

use App\Models\TukarTambah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TukarTambahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('public.TukarTambah.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // Validasi data
        $validated = $request->validate([
            // Data pelanggan
            'nama' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',

            // iPhone lama
            'model_lama' => 'required|string|max:100',
            'storage' => 'required|string|max:20',
            'battery_health' => 'required|integer|min:0|max:100',
            'warna' => 'nullable|string|max:100',
            'kondisi_fisik' => 'required|in:Sangat Baik,Baik,Cukup,Rusak',
            'kelengkapan' => 'required|in:Lengkap,Unit Saja,Sebagian',
            'kondisi_fungsi' => 'nullable|string',
            'foto_iphone' => 'nullable|array',
            'foto_iphone.*' => 'image|mimes:jpg,jpeg,png|max:5120',

            // iPhone tujuan
            'model_tujuan' => 'required|string|max:100',
            'storage_tujuan' => 'required|string|max:20',

            // Catatan
            'catatan' => 'nullable|string',
        ]);

        // Upload beberapa foto iPhone
        $fotoPaths = [];

        if ($request->hasFile('foto_iphone')) {
            foreach ($request->file('foto_iphone') as $foto) {
                $fotoPaths[] = $foto->store(
                    'tukar-tambah',
                    'public'
                );
            }
        }

        // Simpan data ke database
        TukarTambah::create([
            'nama' => $validated['nama'],
            'no_whatsapp' => $validated['no_whatsapp'],
            'email' => $validated['email'] ?? null,

            'model_lama' => $validated['model_lama'],
            'storage' => $validated['storage'],
            'battery_health' => $validated['battery_health'],
            'warna' => $validated['warna'] ?? null,
            'kondisi_fisik' => $validated['kondisi_fisik'],
            'kelengkapan' => $validated['kelengkapan'],
            'kondisi_fungsi' => $validated['kondisi_fungsi'] ?? null,
            'foto_iphone' => $fotoPaths,

            'model_tujuan' => $validated['model_tujuan'],
            'storage_tujuan' => $validated['storage_tujuan'],

            'catatan' => $validated['catatan'] ?? null,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('tukartambah.index')
            ->with('success', 'Pengajuan tukar tambah berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(TukarTambah $tukarTambah)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TukarTambah $tukarTambah)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TukarTambah $tukarTambah)
    {
        //
    }

    /**
     * Display trade-in submissions in the admin panel.
     */
    public function adminIndex()
    {
        $tukarTambahs = TukarTambah::latest()->get();
        return view('admin.TukarTambah.index', compact('tukarTambahs'));
    }

    /**
     * Update the status of a trade-in submission.
     */
    public function updateStatus(Request $request, TukarTambah $tukarTambah)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Diproses,Disetujui,Ditolak'],
        ]);

        $tukarTambah->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.tukartambah.index')
            ->with('success', 'Status pengajuan tukar tambah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TukarTambah $tukarTambah)
    {
        if (is_array($tukarTambah->foto_iphone)) {
            foreach ($tukarTambah->foto_iphone as $fotoPath) {
                if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                    Storage::disk('public')->delete($fotoPath);
                }
            }
        }

        $tukarTambah->delete();

        return redirect()
            ->route('admin.tukartambah.index')
            ->with('success', 'Pengajuan tukar tambah berhasil dihapus.');
    }
}
