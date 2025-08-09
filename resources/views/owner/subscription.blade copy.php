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
            <div class="col-sm-6 offset-sm-3">
                @include('partials.alert')
                @include('partials.errors')
            </div>
            @if (!auth()->user()->subscribed('default'))
            @else
            @endif
            <div class="col-sm-6 offset-sm-3">
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">{{ $title }}</div>
                    </div>
                    <div class="card-body">
                        @if (!auth()->user()->subscribed('default'))
                            @foreach ($plans as $plan)
                                <div class="text-center">
                                    <h5 class="">{{ $plan->name }}</h5>
                                    <h2 class="text-primary mb-3">${{ $plan->price }} <small
                                            class="text-muted">/month</small></h2>
                                    <p class="card-text mb-4">
                                        Get access to all premium features with our monthly subscription plan.
                                    </p>
                                    <form action="{{ route('owner.subscription.store') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                        <button type="submit" class="btn btn-primary">
                                            Subscribe Now
                                        </button>
                                    </form>

                                </div>
                            @endforeach
                        @else
                            {{-- User has active subscription --}}
                            @php
                                $subscription = auth()->user()->subscription('default');
                                $isOnGracePeriod = $subscription?->onGracePeriod();
                                $endsAt = $subscription?->ends_at;
                            @endphp

                            <div class="text-center">
                                {{-- <h5 class="mb-2">Your Subscription</h5> --}}

                                @if ($isOnGracePeriod)
                                    {{-- Grace period status --}}
                                    <div class="alert alert-warning mb-4">
                                        <h6 class="alert-heading">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Subscription Cancelled
                                        </h6>
                                        <p class="mb-2">
                                            Your subscription has been cancelled but you still have access until
                                            <strong>{{ $endsAt->format('M d, Y') }}</strong>
                                        </p>
                                        <p class="mb-0">
                                            <strong>{{ round(now()->diffInDays($endsAt)) }} days</strong> remaining
                                        </p>
                                    </div>

                                    <form action="{{ route('owner.subscription.resume') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-play"></i> Continue Subscription
                                        </button>
                                    </form>
                                @else
                                    {{-- Active subscription --}}
                                    <div class="alert alert-success mb-4">
                                        <h6 class="alert-heading">
                                            <i class="fas fa-check-circle"></i>
                                            Active Subscription
                                        </h6>
                                        <p class="mb-0">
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
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
