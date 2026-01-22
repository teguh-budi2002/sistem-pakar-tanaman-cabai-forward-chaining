<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyakit extends Model
{
    protected $fillable = ['kode', 'nama', 'deskripsi', 'solusi'];

    public function gejalas(): BelongsToMany
    {
        return $this->belongsToMany(Gejala::class, 'penyakit_gejalas');
    }

    public function diagnosas(): HasMany
    {
        return $this->hasMany(Diagnosa::class);
    }
}
