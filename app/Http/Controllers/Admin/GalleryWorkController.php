<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryWork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class GalleryWorkController extends Controller
{

    public function index(): View
    {
        $galleryWorks = GalleryWork::paginate(10);

        return view('admin.galleryWorks.index', compact('galleryWorks'));
    }


    public function create(): View
    {

        return view('admin.galleryWorks.form');
    }


    public function store(Request $request): RedirectResponse
    {
        $params = $request->all();

        if($request->has('image')){

            $params['image'] = Storage::put('/public/galleryWorks', $params['image']);
        }

        GalleryWork::create($params);

        return redirect()->route('galleryWorks.index');
    }


    public function show(GalleryWork $galleryWork): View
    {
        return view('admin.galleryWorks.show', compact('galleryWork'));
    }


    public function edit(GalleryWork $galleryWork) : View
    {
        return view('admin.galleryWorks.form', compact('galleryWork'));
    }


    public function update(Request $request, GalleryWork $galleryWork): RedirectResponse
    {
        $params = $request->all();

        if($request->has('image')){

            if($galleryWork->image !== null) Storage::delete($galleryWork->image);

            $params['image'] = Storage::put('/public/galleryWorks', $params['image']);
        }

        $galleryWork->update($params);

        return redirect()->route('galleryWorks.index');
    }


    public function destroy(GalleryWork $galleryWork): RedirectResponse
    {
        $galleryWork->delete();

        return redirect()->route('galleryWorks.index');
    }
}
