<?php

namespace App\Http\Controllers;

use App\Filters\ProductFilter;
use App\Models\Category;
use App\Models\GalleryWork;
use App\Models\Product;
use App\Models\Property;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;

class IndexController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')
            ->where('recommended', '!=', null)
            ->get()
            ->sortBy('recommended');

        $works = Work::all();

        $galleryWorks = GalleryWork::limit(13)->get();

        return view('index', compact('products', 'works', 'galleryWorks'));
    }

    public function showCategory($code): View
    {

        $category = Category::where('code', $code)->first();

        $breadcrumbs = $category ? $category->getParents() : "";

        return view('category', compact('category', 'breadcrumbs'));

    }

    public function showProduct(string $categoryCode, string $productCode): View
    {

        $product = Product::where('code', $productCode)->with('sku')->first();

        $category = Category::where('code', $categoryCode)->first();

        $breadcrumbs = $category ? $category->getParents() : "";

        $recommendedProducts = Product::where('category_id', $product->category->id)->inRandomOrder()->limit(8)->get();

        return view('product', compact('product', 'recommendedProducts', 'category','breadcrumbs'));

    }

    public function ourWorks(): View
    {

        $galleryWorks = GalleryWork::all();

        return view('ourWorks', compact('galleryWorks'));
    }

    public function services(): View
    {

        $services = Work::all();

        return view('services', compact('services'));
    }

    public function showCatalog(ProductFilter $request): View
    {

        $products = Product::filter($request)->paginate(10);

        $properties = Property::whereIn('name', ['Страна происхождения', 'Водостойкий', 'Класс нагрузки'])->with('propertyOptions')->get();

        return view('catalog', compact('products', 'properties'));
    }

    public function showService($serviceCode): View
    {

        $service = Work::where('code', $serviceCode)->first();

        return view('service', compact('service'));
    }

}
