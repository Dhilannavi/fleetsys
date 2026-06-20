<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeaAnalysis extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    
    public function results()
    {
        return $this->hasMany(DeaResult::class);
    }

    /**
     * The user who created this DEA analysis session.
     */
    public function user()
    {
        return $this->belongsTo(AppUser::class, 'user_id');
    }
}
