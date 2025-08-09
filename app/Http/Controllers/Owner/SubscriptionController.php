<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans = Plan::whereActive(true)->get();

        return view('owner.subscription', compact('plans'));
    }

    /**
     * Create new subscription
     */
    public function store(Request $request)
    {
        $user = $request->user();

        // Redirect if already subscribed
        // if ($user->subscribed('default')) {
        //     return redirect()->route('owner.subscription.index')
        //         ->with('error', 'You already have an active subscription.');
        // }

        // validate request
        $request->validate(['plan_id' => ['required', 'string', 'exists:plans,id']]);

        // find plan
        $plan = Plan::select(['stripe_price_id', 'price'])->find($request->plan_id);
        try {
            // Check if plan is free
            if ($plan->price == 0) {
                $user->newSubscription('default', $plan->stripe_price_id)->create();
                return redirect()->route('owner.subscription.index')
                    ->with('success', 'You have successfully subscribed to the free plan.');
            } else {
                // Create the subscription checkout
                return $user->newSubscription('default', $plan->stripe_price_id)
                    ->checkout([
                        'success_url' => route('owner.checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
                        'cancel_url' => route('owner.checkout-cancel'),
                    ]);
            }
        } catch (\Exception $e) {
            return redirect()->route('owner.subscription.index')
                ->with('error', 'There was an error creating your subscription: ' . $e->getMessage());
        }
    }

    /**
     * Cancel the subscription
     */
    public function cancel(Request $request)
    {
        $user = $request->user();

        if (!$user->subscribed('default')) {
            return redirect()->route('owner.subscription.index')
                ->with('error', 'You do not have an active subscription to cancel.');
        }

        try {
            $user->subscription('default')->cancel();

            return redirect()->route('owner.subscription.index')
                ->with('success', 'Subscription cancelled successfully. You will continue to have access until the end of your billing period.');
        } catch (\Exception $e) {
            return redirect()->route('owner.subscription.index')
                ->with('error', 'There was an error cancelling your subscription: ' . $e->getMessage());
        }
    }

    /**
     * Resume the subscription
     */
    public function resume(Request $request)
    {
        $user = $request->user();
        $subscription = $user->subscription('default');

        if (!$subscription || !$subscription->onGracePeriod()) {
            return redirect()->route('owner.subscription.index')
                ->with('error', 'Unable to resume subscription.');
        }

        try {
            $subscription->resume();

            return redirect()->route('owner.subscription.index')
                ->with('success', 'Subscription resumed successfully!');
        } catch (\Exception $e) {
            return redirect()->route('owner.subscription.index')
                ->with('error', 'There was an error resuming your subscription: ' . $e->getMessage());
        }
    }
}
