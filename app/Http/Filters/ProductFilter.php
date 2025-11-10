<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends Filter
{
    public function price(Builder $builder, $value) : void
    {
        $builder->where('price', $value);
    }

    public function quantity(Builder $builder, $value) : void
    {
        $builder->where('quantity', $value);
    }
    public function status(Builder $builder, $value) : void
    {
        $builder->where('status', $value);
    }

    public function category_id(Builder $builder, $value) : void
    {
        $builder->where('category_id', $value);
    }

    public function search(Builder $builder, $value) : void
    {
        $builder->where('name', 'ILIKE', "%$value%");
    }
}
