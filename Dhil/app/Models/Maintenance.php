<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{

    protected $guarded = [];
    public function armada() { return $this->belongsTo(Armada::class); }
    public function maintenanceType() { return $this->belongsTo(MaintenanceType::class); }
}

