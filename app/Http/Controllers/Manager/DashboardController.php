<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return view('dashboard', [
            'properties' => number_format(0),
            'tenants' => number_format(0),
            'leases' => number_format(0),
            'payments' => number_format(0),
            'paidPayments' => number_format(0),
            'duePayments' => number_format(0),
            'pastPayments' => number_format(0),
            'balance' => number_format(0),
        ]);
    }
}
