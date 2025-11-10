<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('client.product');
    }

    public function create()
    {
        $products = [
            [
                'name'            => 'Пиво',
                'description'     => 'Пейте пиво, а не ром',
                'price'           => 240,
                'is_published'    => false,
                'quantity'        => 8
            ],
        ];

        $result = array();

        foreach ($products as $product) {
            $result[] = Product::create($product);
        }

        dump($result);
    }

    public function update()
    {
        $product = Product::find(4);

        $result = $product->update([
            'name'            => 'Ножницы',
            'description'     => 'Вжух и чего-то не хватает. Хи-хи',
            'price'           => 319,
            'is_published'    => true,
            'quantity'        => 31
        ]);

        dump($result);
    }

    public function delete()
    {
        $product = Product::find(5);

        $result = $product->delete();

        dump($result);
    }
}
