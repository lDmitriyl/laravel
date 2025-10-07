<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkuRequest;
use App\Models\Product;
use App\Models\Property;
use App\Models\Sku;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SkuController extends Controller
{

    public function index(): View
    {
        $skus = Sku::paginate(10);

        return view('admin.skus.index', compact('skus'));
    }

    public function create(): View
    {
        $properties = Property::all();

        return view('admin.skus.form', compact('properties'));
    }

    public function store(SkuRequest $request): RedirectResponse
    {
        $params = $request->all();

        $pro = Sku::create($params);

        foreach ($params['property_id'] as $prop_id){

            $pro->properties()->attach($prop_id);

        }

        return redirect()->route('skus.index');
    }

    public function show(Sku $sku): View
    {
        return view('admin.skus.show', compact( 'sku'));
    }

    public function edit(Sku $sku): View
    {
        $properties = Property::all();

        return view('admin.skus.form', compact( 'sku', 'properties'));
    }

    public function update(SkuRequest $request,  Sku $sku): RedirectResponse
    {
        $params = $request->all();

        $sku->update($params);

        $sku->properties()->sync($params['property_id']);

        return redirect()->route('skus.index');
    }

    public function destroy(Product $product, Sku $sku): RedirectResponse
    {
        $sku->delete();

        return redirect()->route('skus.index');
    }
}
