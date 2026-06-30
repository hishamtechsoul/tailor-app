<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RackLocation extends Model
{
    protected $guarded = [];

    /**
     * Get the orders stored in this rack location.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
