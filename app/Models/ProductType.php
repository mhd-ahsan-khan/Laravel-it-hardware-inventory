<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductType extends Model{

protected $fillable = ['name','is_active'];
protected $casts = ['is_active'=>'boolean'];

    public function scopeActive($q){ return $q->where('is_active',1); }
}
