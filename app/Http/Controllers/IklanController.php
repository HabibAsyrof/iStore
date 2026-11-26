<?php

namespace App\Http\Controllers;

use App\Models\Iklan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IklanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $iklan = Iklan::all();
        return view('admin.iklan.index', compact('iklan'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.iklan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateIklan($request);

        $fotoPath = $request->file('foto')->store('iklan', 'public');

        Iklan::create([
            'foto' => $fotoPath,
            'deskripsi' => $validated['deskripsi'],
        ]);

        return redirect()
            ->route('iklan.index')
            ->with('success', 'Iklan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Iklan $iklan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Iklan $iklan)
    {
        return view('admin.iklan.edit', compact('iklan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Iklan $iklan)
    {
        $validated = $this->validateIklan($request, isUpdate: true);

        $data = [
            'deskripsi' => $validated['deskripsi'],
        ];

        if ($request->hasFile('foto')) {
            if ($iklan->foto && Storage::disk('public')->exists($iklan->foto)) {
                Storage::disk('public')->delete($iklan->foto);
            }

            $data['foto'] = $request->file('foto')->store('iklan', 'public');
        }

        $iklan->update($data);

        return redirect()
            ->route('iklan.index')
            ->with('success', 'Iklan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Iklan $iklan)
    {
        $iklan->delete();
        return redirect()->route('iklan.index');
    }

    /**
     * Validate request input for creating or updating an advertisement.
     */
    private function validateIklan(Request $request, bool $isUpdate = false): array
    {
        return $request->validate([
            'foto' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'deskripsi' => ['required', 'string', 'max:255'],
        ]);
    }
}
