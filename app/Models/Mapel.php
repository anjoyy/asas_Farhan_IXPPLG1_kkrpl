<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mapel extends Model
{
    protected $table = 'tbl_mapel';

    protected $primaryKey = 'id_mapel';

    public function dataGuru(): HasMany
    {
        return $this->hasMany(
            DataGuru::class,
            'id_mapel',
            'id_mapel'
        );
    }
}