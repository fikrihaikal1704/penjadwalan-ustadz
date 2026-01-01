<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ketersediaan extends Model
{
    protected $fillable = [
        'ustadz_id',
        'tanggal',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Get the ustadz that owns the ketersediaan
     */
    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class);
    }
}
