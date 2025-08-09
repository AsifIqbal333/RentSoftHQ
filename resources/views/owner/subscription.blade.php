@extends('layouts.app')

@php
    $title = 'Subscription';
@endphp
@section('title', $title)

@section('content')
    <div class="container-fluid bg-purple shadow-sm">
        <div class="container pb-2 pt-2">
            <div class="text-white h4">Property Management</div>
        </div>
    </div>

    <div class="bg-white shadow-sm">
        <div class="container">
            <div class="row">
                <nav class="nav nav-underline">
                    <div class="nav-link">{{ $title }} / View</div>
                    <div class="nav-link"></div>
                </nav>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                @include('partials.alert')
                @include('partials.errors')
            </div>

            @foreach ($plans as $plan)
                @php
                    $isSubscribed = auth()->user()->subscribed('default', $plan->stripe_price_id);
                    $subscription = auth()->user()->subscription('default');
                    $isOnGracePeriod = $subscription?->onGracePeriod();
                    $endsAt = $subscription?->ends_at;
                @endphp
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="card">
                        {{-- <div class="card-header bg-purple text-white">
                            <div class="card-header-title">{{ $title }}</div>
                        </div> --}}
                        <div class="card-body">
                            <div class="text-center">
                                <h5 class="">{{ $plan->name }}</h5>
                                <h2 class="text-primary mb-3">${{ $plan->price }} <small class="text-muted">/month</small>
                                </h2>
                                <p class="card-text mb-2">
                                    Get access to all premium features with following features.
                                </p>

                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span>Properties</span>
                                    <span>{{ $plan->properties }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span>Tenants</span>
                                    <span>{{ $plan->tenants }}</span>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <span>Leases</span>
                                    <span>{{ $plan->leases }}</span>
                                </div>

                                @if (!$isSubscribed)
                                    <form action="{{ route('owner.subscription.store') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                        <button type="submit" class="btn btn-primary">
                                            Subscribe Now
                                        </button>
                                    </form>
                                @else
                                    @if ($isOnGracePeriod)
                                        {{-- Grace period status --}}
                                        <div class="alert alert-warning mb-2">
                                            <p class="mb-2">
                                                Your subscription has been cancelled but you still have access until
                                                <strong>{{ $endsAt->format('M d, Y') }}</strong>
                                            </p>
                                            <p class="mb-0">
                                                <strong>{{ round(now()->diffInDays($endsAt)) }} days</strong> remaining
                                            </p>
                                        </div>

                                        <form action="{{ route('owner.subscription.resume') }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-play"></i> Continue Subscription
                                            </button>
                                        </form>
                                    @else
                                        {{-- Active subscription --}}
                                        <div class="alert alert-success mb-2">
                                            <p>
                                                Your subscription is active and will renew on
                                                <strong>{{ auth()->user()->subscription('default')->asStripeSubscription()->current_period_end
                                                    ? \Carbon\Carbon::createFromTimestamp(
                                                        auth()->user()->subscription('default')->asStripeSubscription()->current_period_end,
                                                    )->format('M d, Y')
                                                    : 'N/A' }}</strong>
                                            </p>
                                        </div>

                                        <form action="{{ route('owner.subscription.cancel') }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Are you sure you want to cancel your subscription? You will still have access until the end of your billing period.')">
                                                <i class="fas fa-times"></i> Cancel Subscription
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

@endsection
