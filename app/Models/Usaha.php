<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usaha extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'kategori',
        'kode_kategori',
    ];

    /**
     * Get the user that owns the usaha.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the pendapatans for the usaha.
     */
    public function pendapatans()
    {
        return $this->hasMany(Pendapatan::class);
    }

    /**
     * Get label nama pendapatan based on kategori
     */
    public function getLabelPendapatanAttribute()
    {
        $labels = [
            'perdagangan' => 'Omset',
            'manufaktur' => 'Nilai Produksi',
            'jasa' => 'Pendapatan Jasa',
        ];

        return $labels[$this->kategori] ?? 'Pendapatan';
    }

    /**
     * Get full display name with code
     */
    public function getFullNameAttribute()
    {
        return $this->nama_usaha . ' (' . $this->kode_kategori . ')';
    }
}
