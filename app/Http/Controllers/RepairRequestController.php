<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\RepairRequest;
use Illuminate\Http\Request;

class RepairRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('repairs.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(RepairRequest $repair)
    {
        $repairRequest = $repair->load(['files', 'property']);

        return view('repairs.show', compact('repairRequest'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateStatus(Request $request, RepairRequest $repair)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled'
        ]);

        $repair->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RepairRequest $repairRequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RepairRequest $repairRequest)
    {
        //
    }
}
