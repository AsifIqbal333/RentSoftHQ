<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentType;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return view('payments.index');
    }

    public function paid()
    {
        $isAdmin = is_admin();
        $invoices = Invoice::query()
            ->with(['lease'])
            ->when($isAdmin, fn($q) => $q->with('owner:id,name,email'))
            ->withSum('payments', 'amount')
            ->whereStatus(InvoiceStatus::PAID->value)
            ->latest()
            ->get();

        $payments = [];
        foreach ($invoices as $invoice) {
            if ($isAdmin) {
                $payment['owner'] = $invoice->owner?->name . ' (' . $invoice->owner?->email . ')';
            }
            $payment['lease_id'] = $invoice->lease->id;
            $payment['tenant'] = $invoice->lease?->tenant?->fullname;
            $payment['property'] = $invoice->lease?->property?->house_no;
            $payment['location'] = $invoice->lease?->property?->location;
            $payment['rent_amount'] = number_format($invoice->payments_sum_amount ?? 0);

            $payments[] = $payment;
        }

        return view('payments.paid', compact('payments'));
    }

    public function partial()
    {
        $isAdmin = is_admin();
        $data = Payment::query()
            ->with(['lease'])
            ->when(is_admin(), fn($q) => $q->with('owner:id,name,email'))
            ->whereType(PaymentType::PARTIAL->value)
            ->latest('paid_at')
            ->get();

        $payments = [];
        foreach ($data as $item) {
            $payment['id'] = $item->id;
            if ($isAdmin) {
                $payment['owner'] = $item->owner?->name . ' (' . $item->owner?->email . ')';
            }
            $payment['tenant'] = $item->lease?->tenant?->fullname;
            $payment['property'] = $item->lease?->property?->house_no;
            $payment['location'] = $item->lease?->property?->location;
            $payment['paid_amount'] = number_format($item->amount);
            $payment['balance'] = number_format($item->previous_balance);
            $payment['paid_at'] = $item->paid_at->format('m-d-Y');

            $payments[] = $payment;
        }

        return view('payments.partial', compact('payments'));
    }

    public function due()
    {
        return view('payments.due');
    }

    public function pastDue()
    {
        return view('payments.past-due');
    }
}
