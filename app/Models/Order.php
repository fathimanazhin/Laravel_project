<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'total_price',
    ];

    // Relationships

    // An order belongs to a customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // An order belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}