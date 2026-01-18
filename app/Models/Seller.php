<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use App\Models\Product;


class Seller extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'mobile_no',
        'country',
        'state',
        'skills',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'skills' => 'array',
    ];

    /**
     * Seller has multiple products
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}

