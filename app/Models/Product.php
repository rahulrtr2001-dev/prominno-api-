<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'name',
        'description',
    ];

    /**
     * Product has multiple brands
     */
    public function brands()
    {
        return $this->hasMany(Brand::class);
    }

    /**
     * Product belongs to a seller
     */
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}

