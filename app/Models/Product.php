<?php

namespace App\Models;

use App\Filters\QueryFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'sku_id', 'description', 'image', 'category_id',
        'price', 'recommended', 'meta_title', 'meta_description', 'meta_keywords'];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function propertyOptions(){
        return $this->belongsToMany(PropertyOption::class, 'product_property_option', 'product_id', 'property_option_id')->withTimestamps();
    }

    public function sku(){
        return $this->belongsTo(Sku::class);
    }

    public function orders(){
        return $this->belongsToMany(Order::class)->withPivot(['count','price'])->withTimestamps();
    }

    public function getImages(){

        return  $this->image ? json_decode($this->image) : [''];

    }

    public function scopeFilter(Builder $builder, QueryFilter $filter){
        return $filter->apply($builder);
    }


}
