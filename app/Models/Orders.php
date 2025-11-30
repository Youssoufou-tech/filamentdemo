<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ add this import


class Orders extends Model
{
   use HasFactory, SoftDeletes;


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_number',
        'customer_id',
        'image',
        'name',
        'brand',
        'visibility',
        'price',
        'total_price',
        'sku',
        'order_date',
        'quantity',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'visibility' => 'boolean',
        'price' => 'decimal:2',
    ];
     
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customers::class);
    }
}

