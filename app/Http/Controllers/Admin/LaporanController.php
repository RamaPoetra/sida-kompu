<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeriodeLaporan;
use App\Models\PeriodeLog;
use App\Models\Dokumentasi;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Kegiatan;
use App\Models\User;
use Carbon\Carbon;

class LaporanController extends Controller
{

    public function __construct()
    {
        $this->middleware('role:admin');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->endOfMonth()->toDateString();

        $bulan = Carbon::parse($from)->month;
        $tahun = Carbon::parse($from)->year;

        $periode = PeriodeLaporan::firstOrCreate(
            ['bulan' => $bulan, 'tahun' => $tahun],
            ['is_locked' => false]
        );

        $users = User::withCount([
            'kegiatan as total_kegiatan' => function ($q) use ($from, $to) {
                $q->whereBetween('tanggal_kegiatan', [$from, $to]);
            }
        ])->get();

        $lastLock = PeriodeLog::where('action','LOCK')->latest()->first();
        
        $allPeriodes = PeriodeLaporan::orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        return view('admin.laporan.index', compact(
            'users',
            'from',
            'to',
            'bulan',
            'tahun',
            'periode',
            'allPeriodes',
            'lastLock'
        ));
    }

    private function ambilDataLaporan($from, $to)
    {
        return Kegiatan::with('dokumentasis')
            ->whereBetween('tanggal_kegiatan', [$from, $to])
            ->orderBy('tanggal_kegiatan')
            ->get()
            ->map(function ($k) {
                $dok = $k->dokumentasis->first();

                return [
                    'tanggal'  => $k->tanggal_kegiatan,
                    'bulan'    => Carbon::parse($k->tanggal_kegiatan)->format('Y-m'),
                    'foto'     => $dok?->foto,
                    'link'     => $dok?->link, 
                    'platform' => $dok?->platform,
                ];
            })
            ->filter(fn($x) => $x['foto'] != null)
            ->values();
    }

    public function draft(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;
    
        $items = $this->ambilDataLaporan($from, $to);
        $grouped = $items->groupBy('bulan');
    
        return view('admin.laporan.draft', [
            'items' => $grouped,
            'from'  => $from,
            'to'    => $to
        ]);
    }

    public function exportPdf(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;
    
        $items = $this->ambilDataLaporan($from, $to);
        $grouped = $items->groupBy('bulan');
    
        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'items' => $grouped
        ])->setPaper('a4', 'portrait');
    
        return $pdf->download('Laporan_Kegiatan.pdf');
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
     * LOCK PERIODE
     */
    public function lock(Request $request)
    {
        $from = Carbon::parse($request->from)->startOfMonth();
        $to   = Carbon::parse($request->to)->startOfMonth();
    
        $firstPeriode = null;
    
        while ($from <= $to) {
    
            $p = PeriodeLaporan::updateOrCreate(
                [
                    'bulan' => $from->month,
                    'tahun' => $from->year
                ],
                [
                    'is_locked' => true
                ]
            );
    
            if (!$firstPeriode) {
                $firstPeriode = $p;
            }
    
            $from->addMonth();
        }
    
        if ($firstPeriode) {
            PeriodeLog::create([
                'periode_id' => $firstPeriode->id,
                'action' => 'LOCK',
                'from' => $request->from,
                'to' => $request->to
            ]);
        }
    
        return back()->with('success','Periode berhasil dikunci.');
    }

    public function unlock(Request $request)
    {
        $from = Carbon::parse($request->from)->startOfMonth();
        $to   = Carbon::parse($request->to)->startOfMonth();

        $firstPeriode = null;

        while ($from <= $to) {

            $p = PeriodeLaporan::where('bulan',$from->month)
                ->where('tahun',$from->year)
                ->first();

            if ($p) {
                $p->update(['is_locked' => false]);
                if (!$firstPeriode) $firstPeriode = $p;
            }

            $from->addMonth();
        }

        if ($firstPeriode) {
            PeriodeLog::create([
                'periode_id' => $firstPeriode->id,
                'action' => 'UNLOCK',
                'from' => $request->from,
                'to' => $request->to
            ]);
        }

        return back()->with('success','Periode berhasil dibuka.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, User $user)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->endOfMonth()->toDateString();

        $kegiatans = $user->kegiatan()
            ->whereBetween('tanggal_kegiatan', [$from, $to])
            ->orderBy('tanggal_kegiatan')
            ->get();

        return view('admin.laporan.show', compact(
            'user',
            'kegiatans',
            'from',
            'to'
        ));
    }

    public function preview(Request $request)
    {
        return view('reports.preview');
    }

    public function export(Request $request)
    {
        return 'EXPORT PDF';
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
