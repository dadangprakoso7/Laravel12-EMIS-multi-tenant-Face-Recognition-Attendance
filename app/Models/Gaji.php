<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    //
    protected $guarded = ["id"];

    public function pendidik()
    {
        return $this->belongsTo(\App\Models\Pendidik::class, "nip", "nip");
    }

    public function periode()
    {
        return $this->belongsTo(\App\Models\Periode::class);
    }
}
