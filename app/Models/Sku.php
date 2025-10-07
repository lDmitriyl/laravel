<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sku extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name'];

    public function products(){
        return $this->hasMany(Product::class);
    }

    public function properties(){
        return $this->belongsToMany(Property::class, 'sku_property', 'sku_id', 'property_id')->withTimestamps();
    }
}
