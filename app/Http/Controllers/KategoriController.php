<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori = Kategori::all();
        return view('admin.kategori.index', compact('kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateKategori($request);

        $imagePath = $request->file('image')->store('kategori', 'public');

        Kategori::create([
            'kategori_hp' => $validated['kategori_hp'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $validated = $this->validateKategori($request, isUpdate: true);

        $data = [
            'kategori_hp' => $validated['kategori_hp'],
        ];

        if ($request->hasFile('image')) {
            if ($kategori->image && Storage::disk('public')->exists($kategori->image)) {
                Storage::disk('public')->delete($kategori->image);
            }

            $data['image'] = $request->file('image')->store('kategori', 'public');
        }

        $kategori->update($data);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        if ($kategori->image && Storage::disk('public')->exists($kategori->image)) {
            Storage::disk('public')->delete($kategori->image);
        }

        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Validate request input for creating or updating a category.
     */
    private function validateKategori(Request $request, bool $isUpdate = false): array
    {
        return $request->validate([
            'kategori_hp' => ['required', 'string', 'max:100'],
            'image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);
    }
}
