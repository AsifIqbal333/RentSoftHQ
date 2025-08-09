<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Enums\PropertyStatus;
use App\Http\Requests\LeaseRequest;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('leases.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leases.create', [
            'properties' => Property::select(['id', 'owner_id', 'location', 'rent'])->whereStatus(PropertyStatus::VACANET->value)->get(),
            'tenants' => Tenant::select(['id', 'owner_id', 'first_name', 'last_name'])->orderBy('first_name')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeaseRequest $request)
    {
        if (is_onwer()) {
            $plan = request()->user()->plan();
            if (!$plan) {
                return back()->with('error', 'You need to subscribe to a plan to create leases.');
            }
            if ($plan->leases <= Lease::count()) {
                return back()->with('error', 'You have reached your leases limit for your subscribed plan.');
            }
        }


        $data = $request->validated();
        $data['owner_id'] = is_admin() ? $data['owner_id'] : auth()->id();
        $data['active'] = true;

        DB::transaction(function () use ($data) {
            $lease = Lease::create($data);

            // update property
            $lease->property()->update(['status' => PropertyStatus::OCCUPIED->value]);
        });


        return redirect()->route(route_name() . '.leases.index')
            ->with('success', 'Lease created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lease $lease)
    {
        $lease->load(['property', 'tenant']);
        return view('leases.show', compact('lease'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lease $lease)
    {
        return view('leases.edit', [
            'lease' => $lease,
            'properties' => Property::select(['id', 'owner_id', 'location', 'rent'])->where(function ($query) use ($lease) {
                $query->where('status', PropertyStatus::VACANET->value)
                    ->orWhere('id', $lease->property_id);
            })->get(),
            'tenants' => Tenant::select(['id', 'owner_id', 'first_name', 'last_name'])->orderBy('first_name')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeaseRequest $request, Lease $lease)
    {
        $lease->update($request->validated());

        return redirect()->route(route_name() . '.leases.index')
            ->with('success', 'Lease updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lease $lease)
    {
        //
    }
}
