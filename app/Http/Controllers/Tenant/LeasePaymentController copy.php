<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\PaymentMode;
use App\Http\Controllers\Controller;
use App\Enums\FineStatus;
use App\Enums\InvoiceStatus;
use App\Http\Requests\TenantLeasePaymentRequest;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\Payment;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Stripe;

class LeasePaymentController extends Controller
{
    /**
     * Create a new class instance.
     */
    public function __construct(public PaymentService $service)
    {
        //
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Lease $lease)
    {
        abort_if($lease->tenant_id != tenant_id(), 403);
        $data = $this->service->calculateLeaseBalance($lease);
        $stripe_key = setting('stripe-public-key', owner_id());

        return view('tenant.leases.payment', compact('lease', 'data', 'stripe_key'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TenantLeasePaymentRequest $request, Lease $lease)
    {
        abort_if($lease->tenant_id != tenant_id(), 403);
        $paidAmount = (float) $request->paid_amount;

        $stripe_secret = setting('stripe-secret-key', owner_id());
        Stripe\Stripe::setApiKey($stripe_secret);

        DB::beginTransaction();
        try {
            $payment = Stripe\Charge::create([
                "amount" => $request->paid_amount * 100,
                "currency" => 'usd',
                "source" => $request->stripe_token,
                "description" => "Payment for lease ID: {$lease->id}"
            ]);

            if ($payment->status !== "succeeded") {
                DB::rollback();

                return back()
                    ->with('error', 'Payment processing failed')
                    ->withInput();
            }

            $this->service->processPayment($lease, $paidAmount, now(), PaymentMode::CARD->value, $payment->id);

            DB::commit();

            return redirect()->route('tenant.leases.index')
                ->with('success', 'Payment processed successfully!');

        } catch (\Exception $e) {
            DB::rollback();

            return back()
                ->with('error', 'Payment processing failed: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get payment history for a lease
     */
    // public function paymentHistory(Lease $lease)
    // {
    //     $payments = Payment::whereHas('invoice', function ($query) use ($lease) {
    //         $query->where('lease_id', $lease->id);
    //     })
    //         ->with([
    //             'invoice' => function ($query) {
    //                 $query->with('fine');
    //             }
    //         ])
    //         ->orderBy('paid_at', 'desc')
    //         ->paginate(15);

    //     return view('leases.payment-history', compact('lease', 'payments'));
    // }
}
