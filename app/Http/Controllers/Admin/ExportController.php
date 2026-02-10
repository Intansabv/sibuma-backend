<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use Illuminate\Http\Request;
use App\Exports\PendapatanExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * Export pendapatan to Excel
     */
    public function exportPendapatan(Request $request)
    {
        $kategori = $request->get('kategori');
        $bulan = $request->get('bulan');

        $filename = 'pendapatan_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new PendapatanExport($kategori, $bulan), $filename);
    }

    /**
     * Export all data
     */
    public function exportAll()
    {
        $filename = 'sibuma_all_data_' . date('Y-m-d_His') . '.xlsx';

        return Excel::download(new PendapatanExport(), $filename);
    }
}
