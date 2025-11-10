<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'quantity', 'total'];

    // avtomatik total hisoblash (agar kerak bo'lsa)
    public static function booted()
    {
        static::saving(function ($product) {
            $product->total = $product->price * $product->quantity;
        });
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
