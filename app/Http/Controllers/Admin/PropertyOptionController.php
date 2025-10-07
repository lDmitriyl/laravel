<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyOptionRequest;
use App\Models\Property;
use App\Models\PropertyOption;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PropertyOptionController extends Controller
{

    public function index(Property $property): View
    {
        $propertyOptions = $property->propertyOptions()->paginate(10);

        return view('admin.property-options.index', compact( 'property','propertyOptions'));
    }

    public function create(Property $property): View
    {
        return view('admin.property-options.form', compact('property'));
    }


    public function store(PropertyOptionRequest $request, Property $property): RedirectResponse
    {
        $params = $request->all();

        $params['property_id'] = $request->property->id;

        PropertyOption::create($params);

        return redirect()->route('property-options.index', $property);
    }


    public function show(Property $property, PropertyOption $propertyOption): View
    {
        return view('admin.property-options.show', compact('propertyOption'));
    }


    public function edit(Property $property, PropertyOption $propertyOption): View
    {
        return view('admin.property-options.form',compact('propertyOption', 'property'));
    }

    public function update(PropertyOptionRequest $request, Property $property, PropertyOption $propertyOption): RedirectResponse
    {
        $params = $request->all();

        $propertyOption->update($params);

        return redirect()->route('property-options.index', $property);
    }

    public function destroy(Property $property, PropertyOption $propertyOption): RedirectResponse
    {
        $propertyOption->delete();

        return redirect()->route('property-options.index', $property);
    }
}
