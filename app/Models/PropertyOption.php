<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyOption extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'property_id'];

    public function property(){
        return $this->belongsTo(Property::class);
    }

    public function products(){
        return $this->belongsToMany(Product::class, 'product_property_option', 'product_id', 'property_option_id');
    }
}
