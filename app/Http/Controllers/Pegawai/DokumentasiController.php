<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class DokumentasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(Request $request, $kegiatan)
    {
        $kegiatan = Kegiatan::findOrFail($kegiatan);

        if ($kegiatan->user_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'foto' => 'required|image|max:2048',
            'platform' => 'required|array|min:1',
            'platform.*' => 'in:Instagram,X,YouTube,TikTok',
            'link' => 'nullable|url',
            'keterangan' => 'nullable',
        ]);

        $path = $request->file('foto')->store('dokumentasi', 'public');

        $kegiatan->dokumentasis()->create([
            'foto' => $path,
            'platform' => $request->platform,
            'link' => $request->link,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Dokumentasi berhasil ditambahkan');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
        $dok = Dokumentasi::findOrFail($id);

        if ($dok->kegiatan->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'foto' => 'nullable|image|max:2048',
            'platform' => 'required|array|min:1',
            'platform.*' => 'in:Instagram,X,YouTube,TikTok',
            'link' => 'nullable|url',
            'keterangan' => 'nullable',
        ]);

        if ($request->hasFile('foto')) {
            if ($dok->foto && Storage::disk('public')->exists($dok->foto)) {
                Storage::disk('public')->delete($dok->foto);
            }

            $dok->foto = $request->file('foto')->store('dokumentasi', 'public');
        }

        $dok->update([
            'platform' => $request->platform,
            'link' => $request->link,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Dokumentasi berhasil diperbarui');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dok = Dokumentasi::findOrFail($id);

        if ($dok->kegiatan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($dok->foto && Storage::disk('public')->exists($dok->foto)) {
            Storage::disk('public')->delete($dok->foto);
        }

        $dok->delete();

        return back()->with('success', 'Dokumentasi berhasil dihapus');
    }

}
