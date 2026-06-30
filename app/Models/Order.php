<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $guarded = [];

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . now()->format('Ymd') . '-' . rand(1000, 9999);
            }
        });

        static::created(function ($order) {
            $order->invoice()->create([
                'total_amount'   => $order->price * $order->quantity,
                'advance_amount' => 0,
                'balance_amount' => $order->price * $order->quantity,
            ]);
        });

        static::updated(function ($order) {
            if ($order->wasChanged(['price', 'quantity'])) {
                $invoice = $order->invoice;
                if ($invoice) {
                    $total = $order->price * $order->quantity;
                    $invoice->update([
                        'total_amount'   => $total,
                        'balance_amount' => $total - $invoice->advance_amount,
                    ]);
                }
            }
        });
    }

    /**
     * Get the customer that placed the order.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the service associated with the order.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Get the tailor associated with the order.
     */
    public function tailor(): BelongsTo
    {
        return $this->belongsTo(Tailor::class, 'tailor_id');
    }

    /**
     * Get the rack location where the order is stored.
     */
    public function rackLocation(): BelongsTo
    {
        return $this->belongsTo(RackLocation::class, 'rack_location_id');
    }

    /**
     * Get the invoice associated with the order.
     */
    public function invoice(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}


