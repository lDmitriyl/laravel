<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{

    public function index(): View
    {
        $categories = Category::paginate(2);

        return view('admin.categories.index' , compact('categories'));
    }


    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => [],
            'categories' => Category::with('children')->where('parent_id', 0)->get(),
            'delimiter' => '-'
        ]);
    }


    public function store(CategoryRequest $request): RedirectResponse
    {
        $params = $request->all();

        unset($params['image']);

        if($request->has('image')){

            $pathImg = $request->file('image')->store('public/categories');

            $params['image'] = $pathImg;
        }

        Category::create($params);

        return redirect()->route('categories.index');
    }


    public function show(Category $category): View
    {
        return view('admin.categories.show', compact('category'));
    }


    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'categories' => Category::with('children')->where('parent_id', 0)->get(),
            'delimiter' => '-'
        ]);
    }


    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $params = $request->all();

        unset($params['image']);

        if($request->has('image')){

            if($category->image !== null) Storage::delete($category->image);

            $pathImg = $request->file('image')->store('public/categories');

            $params['image'] = $pathImg;
        }

        $category->update($params);

        return redirect()->route('categories.index');
    }


    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('categories.index');
    }
}
