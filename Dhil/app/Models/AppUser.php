<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppUser extends Authenticatable
{
    use HasFactory;
    
    protected $table = 'app_users';
    protected $guarded = [];
    public function role() { return $this->belongsTo(Role::class); }
}


