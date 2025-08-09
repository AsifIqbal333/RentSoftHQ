<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\TenantLeasePaymentRequest;
use App\Models\Lease;
use App\Services\PaymentService;
use Stripe\Stripe;
use Stripe\Checkout\Session;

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

        $lease->load(['property', 'tenant']);
        try {
            $paidAmount = (float) $request->paid_amount;

            $stripe_secret = setting('stripe-secret-key', owner_id());
            // Set property owner Stripe secret key
            Stripe::setApiKey($stripe_secret);

            $lineItems = [];
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $lease->property->house_no . "-" . $lease->property->location,
                        'description' => "Payment of $$paidAmount for the property lease rent.",
                        'images' => [$lease->property->image ? asset($lease->property->image) : null],
                    ],
                    'unit_amount' => $paidAmount * 100, // Convert to cents
                ],
                'quantity' => 1,
            ];

            // Create the checkout session
            $session = Session::create([
                'customer_email' => $lease->tenant->email,
                'payment_method_types' => ['card'], // ,'cashapp'
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('tenant.stripe.checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('tenant.stripe.checkout.cancel') . '?session_id={CHECKOUT_SESSION_ID}',
                'metadata' => [
                    'lease_id' => $lease->id,
                ],
            ]);

            return redirect($session->url);

        } catch (\Exception $e) {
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
