<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'status', 'name', 'phone', 'address', 'comment', 'sum'];

    public function products(){
        return $this->belongsToMany(Product::class)->withPivot(['count','price'])->withTimestamps();
    }

    public function getFullSum(){
        $sum = 0;

        foreach ($this->products as $product) {

            $sum += $product->price * $product->countInOrder;
        }

        return $sum;
    }
}
