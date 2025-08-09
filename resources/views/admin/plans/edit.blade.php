@extends('layouts.app')
@php
    $title = 'Edit Subscription Plan';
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
            <div class="col-sm-6 offset-sm-3">
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">{{ $title }}</div>
                    </div>
                    <div class="card-body">
                        <form name="form" method="POST" action="{{ route('admin.plans.update', $plan) }}">
                            @csrf
                            @method('put')

                            <div class="form-group">
                                <label>Plan Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $plan->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Plan Price</label>
                                <input type="text" name="price" id="price" value="{{ old('price', $plan->price) }}"
                                    class="form-control @error('price') is-invalid @enderror" placeholder="Price">
                                <small class="text-info">We cannot directly update price to stripe, so you need to update
                                    price manually after updating price here for tis product from <a
                                        href="https://dashboard.stripe.com/prices/{{ $plan->stripe_price_id }}"
                                        target="_blank">Stripe Dashboard</a> to charge your users for new price each
                                    month.</small>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Properties</label>
                                <input type="number" name="properties" id="properties"
                                    value="{{ old('properties', $plan->properties) }}"
                                    class="form-control @error('properties') is-invalid @enderror"
                                    placeholder="Number of properties manager can add in plan">
                                @error('properties')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Tenants</label>
                                <input type="number" name="tenants" id="tenants"
                                    value="{{ old('tenants', $plan->tenants) }}"
                                    class="form-control @error('tenants') is-invalid @enderror"
                                    placeholder="Number of tenants manager can add in plan">
                                @error('tenants')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Leases</label>
                                <input type="number" name="leases" id="leases"
                                    value="{{ old('leases', $plan->leases) }}"
                                    class="form-control @error('leases') is-invalid @enderror"
                                    placeholder="Number of leases manager can add in plan">
                                @error('leases')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
