<?php

namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SearchController extends Controller
{

    public function index(Request $request): string
    {
        if ($request->ajax()) {

            $output = '';

            if ($request->search !== '') {

                $products = Product::where('name', 'like', '%' . $request->search . '%')->limit(7)->get();

                if (count($products) > 0) {

                    foreach ($products as $product) {

                        $output .= '
                            <div class="search-output-item d-flex">
                                <div class="flex-grow-3">
                                    <a href="' . route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code, $product->id]) . '">
                                        <img src="' . Storage::url($product->getImages()[0]) . '" width="80px" alt="">
                                    </a>
                                </div>
                                <div class="flex-grow-1 search-output-item-text">
                                    <a href="' . route('product', [isset($category->code) ? $category->code : $product->category->code, $product->code, $product->id]) . '">' . $product->name . '</a>
                                </div>

                            </div>

                            ';
                    }
                } else {

                    $output .= 'Нет результатов';
                }

                return $output;

            }

            return $output;
        }
    }

}
