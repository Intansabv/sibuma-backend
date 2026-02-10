<?php

namespace App\Exports;

use App\Models\Pendapatan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PendapatanExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $kategori;
    protected $bulan;

    public function __construct($kategori = null, $bulan = null)
    {
        $this->kategori = $kategori;
        $this->bulan = $bulan;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Pendapatan::with(['usaha.user', 'catatan']);

        if ($this->kategori) {
            $query->whereHas('usaha', function($q) {
                $q->where('kategori', $this->kategori);
            });
        }

        if ($this->bulan) {
            $query->where('bulan', $this->bulan);
        }

        return $query->orderBy('bulan', 'desc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Responden',
            'Email',
            'Nama Usaha',
            'Kategori',
            'Kode',
            'Bulan',
            'Jumlah (Rp)',
            'Catatan/Keluhan',
            'Tanggal Input',
        ];
    }

    /**
     * @var Pendapatan $pendapatan
     */
    public function map($pendapatan): array
    {
        return [
            $pendapatan->id,
            $pendapatan->usaha->user->name,
            $pendapatan->usaha->user->email,
            $pendapatan->usaha->nama_usaha,
            ucfirst($pendapatan->usaha->kategori),
            $pendapatan->usaha->kode_kategori,
            $pendapatan->formatted_bulan,
            $pendapatan->jumlah,
            $pendapatan->catatan ? $pendapatan->catatan->isi_catatan : '-',
            $pendapatan->created_at->format('d/m/Y H:i'),
        ];
    }

    /**
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Data Pendapatan SIBUMA';
    }
}
