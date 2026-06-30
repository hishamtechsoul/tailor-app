<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Measurement extends Model
{
    protected $fillable = [
        'customer_id',
        'neck',
        'chest',
        'waist',
        'shoulder',
        'sleeve',
        'hip',
        'length',
        'arm_hole',
        'bicep',
        'elbow_round',
        'thigh_circumference',
        'knee_round',
        'leg_opening',
        'inseam',
        'bottom_opening',
        'bust',
        'underbust',
        'front_neck',
        'back_neck',
    ];

    /**
     * Get the customer that owns the measurement.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
