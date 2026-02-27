<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'seller_id',
        'product_name',
        'product_description',
        'brands',
        'brand_name',
    ];

    // Cast the JSON fields to arrays automatically
    protected $casts = [
        'brands' => 'array',
        'brand_name' => 'array',
    ];

    /**
     * Relationship: A product belongs to a seller (user)
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // Remove this incorrect method:
    // public function products() { return $this->hasMany(Product::class); }
    // A product does not have many products; this was unnecessary.
}