<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $settings = [
            [
                'key' => 'fine-amount',
                'label' => 'Fine Amount'
            ],
            // [
            //     'key' => 'due-date',
            //     'label' => 'Due Date (After how many days the due date will be created for every invoice.)'
            // ],
            // [
            //     'key' => 'grace-days',
            //     'label' => 'Grace Days (After how many days after due date the fines will apply.)'
            // ],
            [
                'key' => 'days-before',
                'label' => 'Invoice Generate Day (How many days before the system will generate invoice for each lease.)'
            ],
            [
                'key' => 'stripe-public-key',
                'label' => 'Stripe Public Key'
            ],
            [
                'key' => 'stripe-secret-key',
                'label' => 'Stripe Secret Key (Will be used for capturing online payment for leases from tenants)'
            ],
        ];

        return view('owner.settings.index', compact('settings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Artisan::call('cache:clear');

        return back()->with('success', 'Site settings updated successfully!');
    }
}
