<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama'])]
class KategoriMenu extends Model
{
    public function menus()
    {
        return $this->hasMany(Menu::class, 'kategori_id');
    }
}
