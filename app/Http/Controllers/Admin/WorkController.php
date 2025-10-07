<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WorkRequest;
use App\Models\Work;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class WorkController extends Controller
{

    public function index(): View
    {
        $works = Work::paginate(10);

        return view('admin.works.index', compact('works'));
    }

    public function create(): View
    {

        return view('admin.works.form');
    }

    public function store(WorkRequest $request): RedirectResponse
    {
        $params = $request->all();

        if($request->has('image')){

            $params['image'] = Storage::put('/public/works', $params['image']);
        }

        Work::create($params);

        return redirect()->route('works.index');
    }


    public function show(Work $work): View
    {
        return view('admin.works.show', compact('work'));
    }

    public function edit(Work $work): View
    {
        return view('admin.works.form', compact('work'));
    }

    public function update(WorkRequest $request, Work $work): RedirectResponse
    {

        $params = $request->all();

        if($request->has('image')){

            if($work->image !== null) Storage::delete($work->image);

            $params['image'] = Storage::put('/public/works', $params['image']);
        }

        $work->update($params);

        return redirect()->route('works.index');
    }

    public function destroy(Work $work): RedirectResponse
    {
        $work->delete();

        return redirect()->route('works.index');
    }
}
