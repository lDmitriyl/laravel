<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryWork extends Model
{
    use HasFactory;
    protected $fillable = ['image'];
}
