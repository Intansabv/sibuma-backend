<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\Catatan;
use App\Models\Usaha;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    /**
     * Get all pendapatan for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->isResponden()) {
            $usaha = Usaha::where('user_id', $user->id)->first();
            
            if (!$usaha) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usaha tidak ditemukan'
                ], 404);
            }

            $pendapatans = Pendapatan::where('usaha_id', $usaha->id)
                ->with('catatan')
                ->orderBy('bulan', 'desc')
                ->get();
        } else {
            // Admin can see all
            $pendapatans = Pendapatan::with(['usaha.user', 'catatan'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return response()->json([
            'success' => true,
            'data' => $pendapatans
        ]);
    }

    /**
     * Store new pendapatan
     */
    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:0',
            'bulan' => 'required|date_format:Y-m',
            'catatan' => 'nullable|string',
        ]);

        $user = $request->user();
        $usaha = Usaha::where('user_id', $user->id)->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Usaha tidak ditemukan'
            ], 404);
        }

        // Check if pendapatan for this month already exists
        $existing = Pendapatan::where('usaha_id', $usaha->id)
            ->where('bulan', $request->bulan)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Pendapatan untuk bulan ini sudah ada. Silakan edit data yang sudah ada.'
            ], 422);
        }

        // Create pendapatan
        $pendapatan = Pendapatan::create([
            'usaha_id' => $usaha->id,
            'jumlah' => $request->jumlah,
            'bulan' => $request->bulan,
        ]);

        // Create catatan if provided
        if ($request->catatan) {
            Catatan::create([
                'pendapatan_id' => $pendapatan->id,
                'isi_catatan' => $request->catatan,
            ]);
        }

        $pendapatan->load('catatan');

        return response()->json([
            'success' => true,
            'message' => 'Pendapatan berhasil ditambahkan',
            'data' => $pendapatan
        ], 201);
    }

    /**
     * Get specific pendapatan
     */
    public function show($id)
    {
        $pendapatan = Pendapatan::with(['usaha', 'catatan'])->find($id);

        if (!$pendapatan) {
            return response()->json([
                'success' => false,
                'message' => 'Pendapatan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pendapatan
        ]);
    }

    /**
     * Update pendapatan
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        $pendapatan = Pendapatan::find($id);

        if (!$pendapatan) {
            return response()->json([
                'success' => false,
                'message' => 'Pendapatan tidak ditemukan'
            ], 404);
        }

        // Update pendapatan
        $pendapatan->update([
            'jumlah' => $request->jumlah,
        ]);

        // Update or create catatan
        if ($request->catatan) {
            Catatan::updateOrCreate(
                ['pendapatan_id' => $pendapatan->id],
                ['isi_catatan' => $request->catatan]
            );
        }

        $pendapatan->load('catatan');

        return response()->json([
            'success' => true,
            'message' => 'Pendapatan berhasil diupdate',
            'data' => $pendapatan
        ]);
    }

    /**
     * Delete pendapatan
     */
    public function destroy($id)
    {
        $pendapatan = Pendapatan::find($id);

        if (!$pendapatan) {
            return response()->json([
                'success' => false,
                'message' => 'Pendapatan tidak ditemukan'
            ], 404);
        }

        $pendapatan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pendapatan berhasil dihapus'
        ]);
    }

    /**
     * Get pendapatan statistics for current user
     */
    public function statistics(Request $request)
    {
        $user = $request->user();
        $usaha = Usaha::where('user_id', $user->id)->first();

        if (!$usaha) {
            return response()->json([
                'success' => false,
                'message' => 'Usaha tidak ditemukan'
            ], 404);
        }

        $pendapatans = Pendapatan::where('usaha_id', $usaha->id)
            ->orderBy('bulan', 'asc')
            ->get();

        $total = $pendapatans->sum('jumlah');
        $average = $pendapatans->avg('jumlah');
        $count = $pendapatans->count();
        $latest = $pendapatans->last();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $total,
                'average' => $average,
                'count' => $count,
                'latest' => $latest,
                'chart_data' => $pendapatans->map(function($item) {
                    return [
                        'bulan' => $item->bulan,
                        'jumlah' => $item->jumlah,
                    ];
                }),
            ]
        ]);
    }
}
