<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use Illuminate\Http\Request;

class LeaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('tenant.leases.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lease $lease)
    {
        abort_if($lease->tenant_id != tenant_id(), 403);
        $lease->load(['property', 'tenant']);
        return view('tenant.leases.show', compact('lease'));
    }
}
