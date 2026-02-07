<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kegiatan;
use Carbon\Carbon;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $now = Carbon::now();
    
        $from = $request->from ?? $now->copy()->startOfMonth()->toDateString();
        $to   = $request->to   ?? $now->copy()->endOfMonth()->toDateString();
    
        $users = User::whereHas('kegiatan', function ($q) use ($from, $to) {
                $q->whereBetween('tanggal_kegiatan', [$from, $to]);
            })
            ->with(['kegiatan' => function ($q) use ($from, $to) {
                $q->whereBetween('tanggal_kegiatan', [$from, $to])
                  ->orderBy('tanggal_kegiatan', 'desc');
            }])
            ->get();
    
        return view('admin.kegiatan.index', compact('users', 'from', 'to'));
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
    public function show(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.show', compact('kegiatan'));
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
