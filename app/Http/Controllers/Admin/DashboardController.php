<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PeriodeLaporan;
use App\Models\Kegiatan;
use App\Models\Dokumentasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->bulan ?? now()->month;
        $selectedYear = $request->tahun ?? now()->year;
        $now = Carbon::now();

        $periode = PeriodeLaporan::firstOrCreate(
            [
                'bulan' => $now->month,
                'tahun' => $now->year
            ],
            [
                'is_locked' => false
            ]
        );

        $totalPegawai = User::role('pegawai')->count();

        $sudahInput = User::role('pegawai')
            ->whereHas('kegiatan', function ($q) use ($selectedYear) {
                $q->whereYear('tanggal_kegiatan', $selectedYear);
            })
            ->count();

        $belumInput = $totalPegawai - $sudahInput;

        $topPegawai = User::role('pegawai')
            ->withCount([
                'kegiatan as total' => function ($q) use ($selectedYear) {
                    $q->whereYear('tanggal_kegiatan', $selectedYear);
                }
            ])
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $totalPerPlatform = [
            'Instagram' => 0,
            'YouTube'   => 0,
            'X'         => 0,
            'TikTok'    => 0,
        ];
        
        $dokumentasis = Dokumentasi::whereYear('created_at', $selectedYear)
            ->whereMonth('created_at', $selectedMonth)
            ->get();
        
        foreach ($dokumentasis as $dok) {
            foreach ($dok->platform ?? [] as $plt) {
                if (isset($totalPerPlatform[$plt])) {
                    $totalPerPlatform[$plt]++;
                }
            }
        }

        $bulanLabels = [];
        $kegiatanCounts = [];

        for ($m = 1; $m <= 12; $m++) {
            $bulanLabels[] = Carbon::create()->month($m)->translatedFormat('M');

            $kegiatanCounts[] = Kegiatan::whereYear('tanggal_kegiatan', $selectedYear)
                ->whereMonth('tanggal_kegiatan', $m)
                ->count();
        }

        $availableYears = PeriodeLaporan::select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        if ($availableYears->isEmpty()) {
            $availableYears = collect([$selectedYear]);
        }

        return view('admin.dashboard', compact(
            'periode',
            'totalPegawai',
            'sudahInput',
            'belumInput',
            'topPegawai',
            'totalPerPlatform',
            'bulanLabels',
            'kegiatanCounts',
            'selectedYear',
            'availableYears',
            'selectedMonth'
        ));
    }
}
