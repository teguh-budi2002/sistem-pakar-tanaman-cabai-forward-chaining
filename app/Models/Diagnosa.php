<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diagnosa extends Model
{
    protected $fillable = [
        'user_id',
        'gejala_ids',
        'penyakit_id',
        'confidence',
        'matched_gejalas'
    ];

    protected $casts = [
        'gejala_ids' => 'array',
        'matched_gejalas' => 'array',
        'confidence' => 'decimal:2'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class);
    }

    public function getJumlahGejalaAttribute(): int
    {
        return count($this->gejala_ids ?? []);
    }
}
