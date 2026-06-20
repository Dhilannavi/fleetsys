<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrder extends Model
{

    protected $guarded = [];

    /** The Client who commissioned this delivery. */
    public function client() { return $this->belongsTo(Client::class); }

    /** The Contract this delivery falls under (nullable). */
    public function contract() { return $this->belongsTo(Contract::class); }

    /** The Driver assigned to this delivery trip. */
    public function driver() { return $this->belongsTo(Driver::class); }

    /** The Armada (vehicle) used for this delivery. */
    public function armada() { return $this->belongsTo(Armada::class); }
}
