<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function live(Request $request)
    {
        try {
            $q = $request->q;
            $user = auth()->user();
    
            if (!$q || strlen($q) < 2) {
                return response()->json(['pegawai' => [], 'kegiatan' => []]);
            }
    
            $pegawai = [];
    
            if ($user->hasRole('admin')) {
                $pegawai = \App\Models\User::where('name', 'like', "%{$q}%")
                    ->limit(5)
                    ->get(['id', 'name', 'nip'])
                    ->map(fn ($u) => [
                        'name' => $u->name,
                        'nip'  => $u->nip,
                        'url'  => route('admin.pegawai.index', $u->id),
                    ]);
            }
    
            $kegiatanQuery = \App\Models\Kegiatan::where('nama_kegiatan', 'like', "%{$q}%");
    
            if ($user->hasRole('pegawai')) {
                $kegiatanQuery->where('user_id', $user->id);
            }
    
            $kegiatan = $kegiatanQuery
                ->with('user')
                ->limit(5)
                ->get()
                ->map(function ($k) use ($user) {
                    
                    $targetUrl = $user->hasRole('admin') 
                        ? route('admin.kegiatan.show', $k->id) 
                        : route('pegawai.kegiatan.show', $k->id);
    
                    return [
                        'judul' => $k->nama_kegiatan,
                        'user'  => $k->user ? $k->user->name : '(tidak diketahui)',
                        'url'   => $targetUrl,
                    ];
                });
    
            return response()->json([
                'pegawai'  => $pegawai,
                'kegiatan' => $kegiatan,
            ]);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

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
    public function store(Request $request)
    {
        //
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
