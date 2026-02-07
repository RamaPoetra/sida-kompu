<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use App\Models\PeriodeLaporan;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kegiatans = Kegiatan::where('user_id', auth()->id())
        ->latest()
        ->get();

        return view('pegawai.kegiatan.index', compact('kegiatans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.kegiatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'deskripsi' => 'nullable|string',
        ]);

        $tanggal = Carbon::parse($request->tanggal_kegiatan);

        $periode = PeriodeLaporan::firstOrCreate(
            [
                'bulan' => $tanggal->month,
                'tahun' => $tanggal->year
            ],
            [
                'is_locked' => false
            ]
        );
    
        if ($periode && $periode->is_locked) {
            return back()->with('error', 'Periode bulan ini sudah dikunci.');
        }

        Kegiatan::create([
            'user_id' => auth()->id(),
            'periode_id' => $periode?->id,  
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'deskripsi' => $request->deskripsi,
        ]);
      
        return redirect()
        ->route('pegawai.kegiatan.index')
        ->with('success', 'Kegiatan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kegiatan $kegiatan)
    {
        if ($kegiatan->user_id != auth()->id()) {
            abort(403);
        }
        $kegiatan->load('dokumentasis');

        return view('pegawai.kegiatan.detail', compact('kegiatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kegiatan $kegiatan)
    {
        abort_if($kegiatan->user_id !== auth()->id(), 403);

        return view('pegawai.kegiatan.edit', compact('kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {
        abort_if($kegiatan->user_id !== auth()->id(), 403);

        $tanggal = Carbon::parse($kegiatan->tanggal_kegiatan);

        $periode = PeriodeLaporan::where('bulan', $tanggal->month)
            ->where('tahun', $tanggal->year)
            ->where('is_locked', true)
            ->first();

        if ($periode) {
            return back()->with('error', 'Periode laporan sudah dikunci. Data tidak bisa diubah.');
        }

        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_kegiatan' => 'required|date',
            'deskripsi' => 'nullable|string',
        ]);

        $kegiatan->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('pegawai.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kegiatan $kegiatan)
    {
        abort_if($kegiatan->user_id !== auth()->id(), 403);

        $tanggal = Carbon::parse($kegiatan->tanggal_kegiatan);

        $periode = PeriodeLaporan::where('bulan', $tanggal->month)
            ->where('tahun', $tanggal->year)
            ->where('is_locked', true)
            ->first();
    
        if ($periode) {
            return back()->with('error', 'Periode bulan ini sudah dikunci.');
        }
    
        $kegiatan->delete();
    
        return back()->with('success', 'Kegiatan berhasil dihapus.');    
    }
}
