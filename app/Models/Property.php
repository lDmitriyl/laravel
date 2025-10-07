<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'order_prop'];

    public function skus(){
        return $this->belongsToMany(Sku::class, 'sku_property', 'sku_id', 'property_id')->withTimestamps();
    }

    public function propertyOptions(){
        return $this->hasMany(PropertyOption::class);
    }
}
