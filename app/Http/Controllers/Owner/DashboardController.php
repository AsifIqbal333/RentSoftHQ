<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $duePayments = Invoice::whereNot('status', InvoiceStatus::PAID->value)->whereMonth('created_at', now()->month)->sum('amount');
        $pastPayments = Invoice::where('status', InvoiceStatus::OVERDUE->value)->sum('amount');
        $currentMonthPayments = Payment::whereMonth('created_at', now()->month)->sum('amount');

        return view('owner.dashboard', [
            'properties' => number_format(Property::count()),
            'tenants' => number_format(Tenant::count()),
            'leases' => number_format(Lease::count()),
            'payments' => number_format(Payment::whereMonth('created_at', now()->month)->count()),
            'paidPayments' => number_format(Payment::whereMonth('created_at', now()->month)->sum('amount')),
            'duePayments' => number_format($duePayments - $currentMonthPayments),
            'pastPayments' => number_format($pastPayments),
            'balance' => number_format($duePayments - $currentMonthPayments),
        ]);
    }
}
