<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $categoriesID = [];

    protected $with = ['children'];

    protected $fillable = ['code', 'name', 'description', 'parent_id', 'image', 'meta_title', 'meta_description', 'meta_keywords'];

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->with('children');;
    }

    public function parent()
    {
        return $this->belongsTo('App\Models\Category', 'parent_id');
    }

    public function products()
    {

        return $this->hasMany(Product::class);

    }

    public function getCategoryAndChildrenId($category)
    {

        $this->categoriesID[] = $category->id;

        if ($category->children->count()) {

            foreach ($category->children as $child) {

                $this->getCategoryAndChildrenId($child);
            }

        }

        return $this->categoriesID;

    }

    public function getParents() {

        $parents = collect([]);

        if($this->parent) {

            $parent = $this->parent;

            while(!is_null($parent)) {

                $parents->push($parent);

                $parent = $parent->parent;
            }

            return $parents->sortKeysDesc();

        } else {

            return $this->name;
        }

    }
}

