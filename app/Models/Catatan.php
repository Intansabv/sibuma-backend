<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pendapatan_id',
        'isi_catatan',
    ];

    /**
     * Get the pendapatan that owns the catatan.
     */
    public function pendapatan()
    {
        return $this->belongsTo(Pendapatan::class);
    }
}
