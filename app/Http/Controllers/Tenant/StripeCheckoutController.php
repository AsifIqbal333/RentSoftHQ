<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\PaymentMode;
use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\StripeClient;
use Stripe\Checkout\Session;

class StripeCheckoutController extends Controller
{
    public function success(Request $request)
    {
        $stripe_secret = setting('stripe-secret-key', owner_id());
        // Set property owner Stripe secret key
        Stripe::setApiKey($stripe_secret);

        // Handle successful payment
        if ($request->session_id) {
            $checkoutSession = Session::retrieve($request->session_id);

            // check if session is complete
            if ($checkoutSession->status === 'complete' && isset($checkoutSession->metadata) && isset($checkoutSession->metadata->lease_id)) {
                $lease = Lease::where('id', $checkoutSession->metadata->lease_id)->first();
                $service = new PaymentService();
                $paidAmount = (float) $checkoutSession->amount_total / 100;

                $service->processPayment($lease, $paidAmount, now(), PaymentMode::CARD->value, $checkoutSession->payment_intent);

                return redirect()->route('tenant.leases.index')
                    ->with('success', 'Payment processed successfully!');
            }
        }

        return to_route('tenant.leases.index')->with('error', 'Something went wrong!');
    }

    public function cancel(Request $request)
    {
        $stripe_secret = setting('stripe-secret-key', owner_id());
        // Set property owner Stripe secret key
        Stripe::setApiKey($stripe_secret);

        // Handle cancelled payment
        if ($request->session_id) {
            $checkoutSession = Session::retrieve($request->session_id);

            if (isset($checkoutSession->metadata) && isset($checkoutSession->metadata->lease_id)) {
                return to_route('tenant.leases.payment', $checkoutSession->metadata->lease_id)->with('error', 'Checkout cancelled successfully!');
            }
        }

        return to_route('tenant.leases.index')->with('error', 'Checkout cancelled successfully!');
    }
}
