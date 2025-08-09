<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $plans = Plan::orderBy('price')->get();

        return view('homepage', [
            'plans' => $plans,
        ]);
        // if ($request->user()) {
        //     return to_route(route_name() . ".dashboard");
        // }

        // return to_route('login');
    }
}
