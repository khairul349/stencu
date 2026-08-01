<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama', 'stok', 'satuan', 'stok_minimum'])]
class BahanBaku extends Model
{
    public function mutasi()
    {
        return $this->hasMany(MutasiStok::class, 'bahan_baku_id');
    }
}
