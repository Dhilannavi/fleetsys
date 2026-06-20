<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeaResult extends Model
{
    use HasFactory;
    
    protected $guarded = [];
    
    public function analysis()
    {
        return $this->belongsTo(DeaAnalysis::class, 'dea_analysis_id');
    }
    
    public function armada()
    {
        return $this->belongsTo(Armada::class, 'armada_id');
    }
}
