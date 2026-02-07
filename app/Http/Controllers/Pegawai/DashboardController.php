<?php

namespace App\Http\Controllers\Pegawai;

use App\Models\Kegiatan;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() 
    {
        $userId = auth()->id();
        $now = \Carbon\Carbon::now();

        $semuaKegiatan = Kegiatan::where('user_id', $userId)->withCount('dokumentasis')->get();
        $totalKegiatan = $semuaKegiatan->count();
        $kegiatanLengkap = $semuaKegiatan->where('dokumentasis_count', '>', 0)->count();
        $kegiatanPerluUpdate = $totalKegiatan - $kegiatanLengkap;

        $userId = auth()->id();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        $statsPlatform = [
            'Instagram' => 0,
            'TikTok'    => 0,
            'X'         => 0,
            'YouTube'   => 0,
        ];

        $dokumentasis = Dokumentasi::whereHas('kegiatan', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->get();

            foreach ($dokumentasis as $dok) {

                if (is_array($dok->platform)) {
                    $platforms = $dok->platform;
                } else {
                    $platforms = json_decode($dok->platform, true);
            
                    if (!is_array($platforms)) {
                        $platforms = array_map('trim', explode(',', (string) $dok->platform));
                    }
                }
            
                foreach ($platforms as $plt) {
                    if (isset($statsPlatform[$plt])) {
                        $statsPlatform[$plt]++;
                    }
                }
            }            

            $recentActivities = Kegiatan::where('user_id', $userId)
            ->with(['dokumentasis:id,kegiatan_id,platform'])
            ->withCount('dokumentasis')
            ->latest()
            ->take(5)
            ->get();
        
        $recentActivities->transform(function ($keg) {
            $keg->platforms_uploaded = $keg->dokumentasis
                ->pluck('platform')
                ->unique()
                ->toArray();
        
            return $keg;
        });

        return view('pegawai.dashboard', compact(
            'totalKegiatan', 
            'kegiatanLengkap', 
            'kegiatanPerluUpdate', 
            'recentActivities',
            'statsPlatform'
        ));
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
