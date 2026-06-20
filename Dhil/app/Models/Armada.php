<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{

    protected $guarded = [];

    /**
     * All maintenance records for this vehicle.
     * Used by Armada::withCount('maintenances') in the Maintenance master list.
     */
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    /**
     * All delivery orders assigned to this vehicle.
     */
    public function deliveryOrders()
    {
        return $this->hasMany(DeliveryOrder::class);
    }
}
