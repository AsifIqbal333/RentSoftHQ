@extends('layouts.app')
@php
    $title = 'Edit Lease';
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
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">Leases</div>
                    </div>
                    <div class="card-body">
                        <form name="form" method="POST" action="{{ route(route_name() . '.leases.update', $lease) }}">
                            @csrf
                            @method('put')

                            @livewire('lease-owner', ['properties' => $properties, 'tenants' => $tenants, 'lease' => $lease])
                            {{-- <div class="form-group">
                                <label>Property</label>
                                <select name="property_id" class="form-control @error('property_id') is-invalid @enderror"
                                    onchange="setAmount(this.value)">
                                    <option value="">-- select --</option>
                                    @foreach ($properties as $property)
                                        <option value="{{ $property->id }}" @selected(old('property_id', $lease->property_id) === $property->id)>
                                            {{ $property->location }}</option>
                                    @endforeach
                                </select>
                                @error('property_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Tenant Name</label>
                                <select name="tenant_id" class="form-control @error('tenant_id') is-invalid @enderror">
                                    <option value="">-- select --</option>
                                    @foreach ($tenants as $tenant)
                                        <option value="{{ $tenant->id }}" @selected(old('tenant_id', $lease->tenant_id) === $tenant->id)>
                                            {{ $tenant->fullname }}</option>
                                    @endforeach
                                </select>
                                @error('tenant_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}

                            <div class="form-group">
                                <label>Amount</label>
                                <input type="text" name="amount" id="amount"
                                    value="{{ old('amount', $lease->amount) }}"
                                    class="form-control @error('amount') is-invalid @enderror" placeholder="Amount"
                                    readonly>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Start Date</label>
                                <input type="text" name="start_date"
                                    value="{{ old('start_date', $lease->started_at->format('m/d/Y')) }}"
                                    class="datepicker form-control @error('start_date') is-invalid @enderror" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Due Date (Date of month)</label>
                                <select name="due_date" class="form-control @error('due_date') is-invalid @enderror">
                                    <option value="">-- select --</option>
                                    @for ($i = 1; $i < 31; $i++)
                                        <option value="{{ $i }}" @selected(old('due_date', $lease->due_date) === $i)>
                                            {{ $i }}</option>
                                    @endfor
                                </select>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Grace Days</label>
                                <input type="number" name="grace_days" id="amount"
                                    value="{{ old('grace_days', $lease->grace_days) }}"
                                    class="form-control @error('grace_days') is-invalid @enderror" placeholder="Grace Days">
                                @error('grace_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control">
                                    <option value="">Choose status</option>
                                    <option value="1" @selected(old('active', $lease->active) == '1')>Active</option>
                                    <option value="0" @selected(old('active', $lease->active) == '0')>Disable</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(function() {
            $(".datepicker").datepicker();
        });
    </script>
    <script>
        const proprties = @json($properties) ?? [];

        function setAmount(id) {
            if (!id) return;

            const property = proprties.find(item => item.id == id);
            $("#amount").val(property ? property.rent : 0);
        }
    </script>
@endpush
