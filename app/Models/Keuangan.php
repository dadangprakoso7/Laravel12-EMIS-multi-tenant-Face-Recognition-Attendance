<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    //
    protected $guarded = ["id"];

    public function periode()
    {
        return $this->belongsTo(\App\Models\Periode::class);
    }
}
