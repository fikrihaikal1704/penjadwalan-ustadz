<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    protected $fillable = [
        'ustadz_id',
        'masjid_id',
        'gambar',
        'judul',
        'deskripsi',
    ];

    /**
     * Get the ustadz that owns the gallery
     */
    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class);
    }

    /**
     * Get the masjid that owns the gallery
     */
    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class);
    }
}
