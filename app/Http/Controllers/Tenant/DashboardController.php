<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use App\Scopes\OwnerScope;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $leasesIds = tenant_lease_ids();

        $invoicesIds = tenant_invoice_ids($leasesIds);

        $paymentQuery = Payment::withoutGlobalScope(OwnerScope::class)->whereIn('invoice_id', $invoicesIds)->whereMonth('created_at', now()->month);
        $payments = $paymentQuery->clone()->count();
        $currentMonthPayments = $paymentQuery->clone()->sum('amount');

        $duePayments = Invoice::withoutGlobalScope(OwnerScope::class)->whereIn('lease_id', $leasesIds)->whereNot('status', InvoiceStatus::PAID->value)->whereMonth('created_at', now()->month)->sum('amount');
        $pastPayments = Invoice::withoutGlobalScope(OwnerScope::class)->whereIn('lease_id', $leasesIds)->where('status', InvoiceStatus::OVERDUE->value)->sum('amount');


        return view('tenant.dashboard', [
            'leases' => number_format(count($leasesIds)),
            'payments' => number_format($payments),
            'duePayments' => number_format($duePayments - $currentMonthPayments),
            'pastPayments' => number_format($pastPayments),
            'balance' => number_format($duePayments - $currentMonthPayments),
        ]);
    }
}
