<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    // protected $fillable = ['name', 'type', 'stock','price','quantity'];
    protected $fillable = ['name','type','price','stock','quantity','is_active','description'];
    protected $casts = ['stock'=>'boolean','is_active'=>'boolean'];


    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_product')
        ->withPivot('qty')->withTimestamps();
    }
}
