<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
protected $fillable = ['name','number'];

    public function products()
{
    return $this->belongsToMany(Product::class, 'customer_product')
        ->withPivot('qty','price_at_sale') // include price snapshot
        ->withTimestamps();
}
    
}
