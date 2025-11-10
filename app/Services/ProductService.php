<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function store($data){
        if($data['category_id'] == 'null') unset($data['category_id']);

        if(!isset($data['tags'])) {
            Product::create($data);
            return;
        }

        $tags = $data['tags'];
        unset($data['tags']);

        Product::create($data)->tags()->attach($tags);
    }

    public function update($product, $data){

        if($data['category_id'] == 'null') unset($data['category_id']);

        if(!isset($data['tags'])) {
            $product->update($data);
            return;
        }

        $tags = $data['tags'];
        unset($data['tags']);

        $product->update($data);

        $product->tags()->sync($tags);
    }

}
