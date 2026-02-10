<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Usaha;
use App\Models\Pendapatan;
use App\Models\Catatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display dashboard
     */
    public function index()
    {
        // Statistics
        $totalUsaha = Usaha::count();
        $totalResponden = User::where('role', 'responden')->count();
        $totalPendapatan = Pendapatan::sum('jumlah');
        $totalEntries = Pendapatan::count();

        // Usaha by kategori
        $usahaByKategori = Usaha::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get();

        // Recent pendapatan with catatan
        $recentPendapatan = Pendapatan::with(['usaha.user', 'catatan'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Chart data - Pendapatan per bulan
        $chartData = Pendapatan::select(
                'bulan',
                DB::raw('SUM(jumlah) as total')
            )
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->limit(12)
            ->get();

        // Pendapatan by kategori
        $pendapatanByKategori = Pendapatan::join('usahas', 'pendapatans.usaha_id', '=', 'usahas.id')
            ->select('usahas.kategori', DB::raw('SUM(pendapatans.jumlah) as total'))
            ->groupBy('usahas.kategori')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsaha',
            'totalResponden',
            'totalPendapatan',
            'totalEntries',
            'usahaByKategori',
            'recentPendapatan',
            'chartData',
            'pendapatanByKategori'
        ));
    }

    /**
     * Display all usaha
     */
    public function usaha()
    {
        $usahas = Usaha::with('user')->get();
        
        return view('admin.usaha', compact('usahas'));
    }

    /**
     * Display all pendapatan
     */
    public function pendapatan(Request $request)
    {
        $query = Pendapatan::with(['usaha.user', 'catatan']);

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->whereHas('usaha', function($q) use ($request) {
                $q->where('kategori', $request->kategori);
            });
        }

        // Filter by bulan
        if ($request->has('bulan') && $request->bulan != '') {
            $query->where('bulan', $request->bulan);
        }

        $pendapatans = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.pendapatan', compact('pendapatans'));
    }

    /**
     * Display catatan/keluhan
     */
    public function catatan()
    {
        $catatans = Catatan::with(['pendapatan.usaha.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.catatan', compact('catatans'));
    }

    /**
     * Detail usaha
     */
    public function detailUsaha($id)
    {
        $usaha = Usaha::with(['user', 'pendapatans.catatan'])->findOrFail($id);
        
        $statistics = [
            'total' => $usaha->pendapatans->sum('jumlah'),
            'average' => $usaha->pendapatans->avg('jumlah'),
            'count' => $usaha->pendapatans->count(),
        ];

        return view('admin.detail-usaha', compact('usaha', 'statistics'));
    }
}
