<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Iklan;
use App\Models\Kategori;
use App\Models\Produk;


class FrontendController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $selectedKategori = $request->query('kategori');
        $search = $request->query('search');

        $iklan = Iklan::all();
        $kategori = Kategori::all();

        $produk = Produk::with('kategori')
            ->when($selectedKategori, function ($query, $selectedKategori) {
                $query->whereHas('kategori', function ($q) use ($selectedKategori) {
                    $q->where('kategori_hp', 'like', "%{$selectedKategori}%");
                });
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('public.index', compact('iklan', 'kategori', 'produk', 'selectedKategori', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);
        $kategori = Kategori::all();

        return view('public.produk.show', compact('produk', 'kategori'));
    }

    /**
     * Redirect authenticated users to WhatsApp to purchase the product.
     */
    public function buy(string $id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);
        $user = Auth::user();
        $whatsappNumber = preg_replace('/\D+/', '', (string) config('services.whatsapp.number', '6281234567890'));
        $hargaFormatted = 'Rp ' . number_format((int) $produk->harga, 0, ',', '.');

        $message = "Halo JPhone, saya {$user->name} ({$user->email}) ingin membeli produk:\n"
            . "- Produk: {$produk->nama_produk}\n"
            . "- Harga: {$hargaFormatted}\n"
            . 'Apakah unit masih tersedia?';

        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode($message);

        return redirect()->away($whatsappUrl);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

}
