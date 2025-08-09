<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Middleware\Authenticated;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(Authenticated::class);
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'username' => ['required', 'string', 'max:30', 'regex:/^\w+$/', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'plan_id' => ['nullable', 'string', 'exists:plans,id'],
        ], [
            'username.regex' => 'Username can only contain letters, numbers, and underscores.',
        ]);
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        $this->guard()->login($user);

        if ($response = $this->registered($request, $user)) {
            return $response;
        }

        // user is registers, now create the owner stripe subscription chekout session.
        $plan_id = $request->plan_id ?? Plan::select(['id'])->whereActive(true)->first()?->id;

        // If no plan is selected, redirect to the dashboard
        if (!$plan_id) {
            return $request->wantsJson()
                ? new JsonResponse([], 201)
                : redirect()->intended(session('login.intended', route(route_name() . '.dashboard')));
        }

        $plan = Plan::select(['stripe_price_id', 'price'])->find($plan_id);

        if ($plan->price == 0) {
            $user->newSubscription('default', $plan->stripe_price_id)->create();
            return to_route(route_name() . '.dashboard')->with('success', 'You have successfully subscribed to the free plan.');
        } else {
            // Create the subscription checkout
            return $user->newSubscription('default', $plan->stripe_price_id)
                ->checkout([
                    'success_url' => route('owner.checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
                    'cancel_url' => route('owner.checkout-cancel'),
                ]);
        }


    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'role_id' => UserRole::OWNER->value,
            'name' => $data['name'] ?? null,
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
