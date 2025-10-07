<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sku;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{

    public function index(Sku $sku): View
    {
        $products = $sku->products()->paginate(10);

        return view('admin.products.index', compact( 'sku','products'));
    }

    public function create(Sku $sku): View
    {

        return view('admin.products.form', [
            'categories' => Category::with('children')->where('parent_id', 0)->get(),
            'delimiter' => '-',
            'sku' => $sku,
        ]);
    }

    public function store(ProductRequest $request, Sku $sku): RedirectResponse
    {
        $params = $request->all();

        foreach ($params['property_option_id'] as $property => $option)
            if (empty($option)) unset($params['property_option_id'][$property]);

        unset($params['image']);

        $params['sku_id'] = $request->sku->id;

        if ($request->has('image')) {

            $params['image'] = '';

            foreach ($request->file('image') as $file) {

                $params['image'] = $params['image'] . '|' . $file->store('public/products');
            }
        }

        $product = Product::create($params);

        $product->propertyOptions()->attach($params['property_option_id']);

        return redirect()->route('products.index', $sku);

    }


    public function show(Sku $sku, Product $product): View
    {

        return view('admin.products.show', compact('product', 'sku'));
    }

    public function edit(Sku $sku, Product $product): View
    {

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::with('children')->where('parent_id', 0)->get(),
            'delimiter' => '-',
            'sku' => $sku,
        ]);
    }


    public function update(ProductRequest $request, Sku $sku, Product $product): RedirectResponse
    {

        $params = $request->all();

        foreach ($params['property_option_id'] as $property => $option)
            if (empty($option)) unset($params['property_option_id'][$property]);

        $params['sku_id'] = $request->sku->id;

        if($request->has('gallery_img')){

            $files = [];

            foreach ($request->file('gallery_img') as $file) {

                $files[] = $file->store('public/products');
            }

            $params['image'] = $this->sortingFiles(json_decode($params['js-sorting']['gallery_img']), $files);

        }else{

            $res = [];

            foreach (json_decode($params['js-sorting']['gallery_img']) as $img){

                $res[]= str_replace('/storage/','',$img);

            }

            $params['image'] = json_encode($res);


        }

        $product->update($params);

        $product->propertyOptions()->sync($params['property_option_id']);

        return redirect()->route('products.edit', [$sku, $product]);
    }


    public function destroy(Sku $sku, Product $product): RedirectResponse
    {

        $product = $product->with('propertyOptions')->find($product->id);

        foreach ($product->propertyOptions as $property) {

            $product->propertyOptions()->detach([$property->id]);

        }

        $product->delete();

        return redirect()->route('products.index', $sku);
    }

    public function deleteImg(Product $product, $skuId, $img): RedirectResponse
    {

        $imagesArr = explode('|', trim($product->image, '|'));

        $res = '';

        foreach ($imagesArr as $key => $file){

            if(trim($file, '/') == base64_decode($img)){

                Storage::delete($file);

                unset($imagesArr[$key]);

            }else{
                $res =  $res . '|' . $file;
            }

        }

        $params['image'] = $res;

        $product->update($params);

        return redirect()->route('products.edit', [$skuId, $product]);
    }

}
