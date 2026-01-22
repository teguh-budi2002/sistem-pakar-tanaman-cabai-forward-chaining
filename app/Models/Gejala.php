<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    protected $fillable = ['kode', 'nama'];

    public function penyakits(): BelongsToMany
    {
        return $this->belongsToMany(Penyakit::class, 'penyakit_gejalas');
    }
}
