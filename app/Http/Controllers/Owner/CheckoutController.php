<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Cashier\Cashier;

class CheckoutController extends Controller
{
    /**
     * Handle checkout success.
     */
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if ($sessionId === null) {
            return;
        }

        $session = Cashier::stripe()->checkout->sessions->retrieve($sessionId);

        if ($session->payment_status !== 'paid') {
            return to_route('owner.subscription.index')->with('error', 'You have not paid for subscription checkout. ');
        }

        return to_route('owner.dashboard')->with('success', 'Subscription created successfully!');
    }

    /**
     * Handle checkout cancel.
     */
    public function cancel(Request $request)
    {
        return to_route('owner.subscription.index')->with('error', 'Subscription checkout cancelled.');
    }
}
