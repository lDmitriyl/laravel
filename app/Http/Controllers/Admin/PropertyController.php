<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PropertyController extends Controller
{

    public function index(): View
    {
        $properties = Property::paginate(10);

        return view('admin.property.index' , compact('properties'));
    }

    public function create(): View
    {
        return view('admin.property.form');
    }

    public function store(PropertyRequest $request): RedirectResponse
    {
        $params = $request->all();

        Property::create($params);

        return redirect()->route('properties.index');
    }


    public function show(Property $property): View
    {
        return view('admin.property.show', compact('property'));
    }

    public function edit(Property $property): View
    {
        return view('admin.property.form', compact('property'));
    }

    public function update(PropertyRequest $request, Property $property): RedirectResponse
    {
        $params = $request->all();

        $property->update($params);

        return redirect()->route('properties.index');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $property->delete();

        return redirect()->route('properties.index');
    }
}
