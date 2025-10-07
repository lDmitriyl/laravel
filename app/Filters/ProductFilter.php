<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends QueryFilter{

    public function country($name): Builder
    {

        return $this->builder->whereHas('propertyOptions', function (Builder $query) use ($name) {
            $query->whereIn('name', $name);
        });
    }


    public function vodostoykiy($name): Builder
    {

        return $this->builder->whereHas('propertyOptions', function (Builder $query) use ($name) {
            $query->whereIn('name', $name);
        });
    }

    public function klass_nagruzki($name): Builder
    {

        return $this->builder->whereHas('propertyOptions', function (Builder $query) use ($name) {
            $query->whereIn('name', $name);
        });
    }

}
