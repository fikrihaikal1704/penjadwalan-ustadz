<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ustadz extends Model
{
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'bio',
        'pendidikan',
        'spesialisasi_materi',
        'telepon',
        'foto',
    ];

    /**
     * Get the user that owns the ustadz
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all jadwals for this ustadz
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    /**
     * Get all ketersediaans for this ustadz
     */
    public function ketersediaans(): HasMany
    {
        return $this->hasMany(Ketersediaan::class);
    }

    /**
     * Get all galleries for this ustadz
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }
}
