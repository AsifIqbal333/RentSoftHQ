<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyRequest;
use App\Models\Property;
use App\Traits\FileUpload;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    use FileUpload;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('properties.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('properties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyRequest $request)
    {
        if (is_onwer()) {
            $plan = request()->user()->plan();
            if (!$plan) {
                return back()->with('error', 'You need to subscribe to a plan to create properties.');
            }
            if ($plan->properties <= Property::where('owner_id', auth()->id())->count()) {
                return back()->with('error', 'You have reached your properties limit for your subscribed plan.');
            }
        }


        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);
        $data['owner_id'] = is_admin() ? $data['owner_id'] : auth()->id();
        $property = Property::create($data);

        // Handle file upload
        if ($request->hasFile('image')) {
            $imagePath = $this->fileUpload($image, 'properties');
            $property->images()->create(['url' => $imagePath]);
        }

        return redirect()->route(route_name() . '.properties.index')
            ->with('success', 'Property created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyRequest $request, Property $property)
    {
        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        $property->update($data);

        // Handle file upload for update
        if ($request->hasFile('image')) {
            if ($property->image) {
                $this->deleteFile($property->image);
            }

            $imagePath = $this->fileUpload($image, 'properties');
            $property->images()->where(['url' => $property->image])->update(['url' => $imagePath]);
        }

        return redirect()->route(route_name() . '.properties.index')
            ->with('success', 'Property updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        return back();
    }
}
