<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pendidik extends Authenticatable
{
    //
    use Notifiable;
    protected $guarded = ["id"];
    protected $hidden = ["password"];
}
