@extends('layouts.app')
@php
    $title = 'Lease Payment';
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
            <div class="col-sm-8 offset-sm-2">
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">Payment Processing</div>
                    </div>
                    <div class="card-body">
                        @include('partials.alert')

                        <!-- Outstanding Balance Breakdown -->
                        <div class="alert alert-info mb-4">
                            <h6><strong>Outstanding Balance Breakdown</strong></h6>
                            <div class="invoice-breakdown">
                                <table class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Due Date</th>
                                            <th>Rent Amount</th>
                                            <th>Fine Amount</th>
                                            <th>Previously Paid</th>
                                            <th>Remaining</th>
                                            <th>Days Overdue</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data['unpaid_invoices'] as $invoice)
                                            @php
                                                $invoiceAmount = (float) $invoice->amount;
                                                $fineAmount = $invoice->fine ? (float) $invoice->fine->amount : 0;
                                                $totalAmount = $invoiceAmount + $fineAmount;
                                                // $previouslyPaid = (float) $invoice->payments->sum('amount');
                                                $previouslyPaid = (float) $invoice->payments_sum_amount;
                                                $remainingAmount = $totalAmount - $previouslyPaid;
                                            @endphp
                                            @if ($remainingAmount > 0)
                                                <tr>
                                                    <td>{{ $invoice->due_date->format('M d, Y') }}</td>
                                                    <td>{{ number_format($invoiceAmount, 2) }}</td>
                                                    <td>{{ number_format($fineAmount, 2) }}</td>
                                                    <td>
                                                        @if ($previouslyPaid > 0)
                                                            <span
                                                                class="badge bg-info">{{ number_format($previouslyPaid, 2) }}</span>
                                                        @else
                                                            <span class="text-muted">0.00</span>
                                                        @endif
                                                    </td>
                                                    <td><strong>{{ number_format($remainingAmount, 2) }}</strong></td>
                                                    <td>
                                                        @php
                                                            // $overdueDays = \Carbon\Carbon::now()->diffInDays(
                                                            //     $invoice->due_date,
                                                            //     false,
                                                            // );
                                                            $overdueDays = $invoice->due_date->diffInDays(now(), false);
                                                        @endphp
                                                        @if ($overdueDays > 0)
                                                            <span class="badge bg-danger">{{ round($overdueDays) }}
                                                                days</span>
                                                        @else
                                                            <span class="badge bg-success">Current</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <form name="form" method="post" action="{{ route('tenant.leases.payment', $lease) }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Property</label>
                                        <input type="text" value="{{ $lease->property?->house_no }}" class="form-control"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Tenant Name</label>
                                        <input type="text" value="{{ $lease->tenant?->fullname }}" class="form-control"
                                            readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Total Outstanding Balance</label>
                                        <input type="text" id="current_balance" value="{{ $data['current_balance'] }}"
                                            class="form-control bg-light" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Current Month Rent</label>
                                        <input type="text" value="{{ $data['current_rent'] }}"
                                            class="form-control bg-light" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label"><strong>Amount Being Paid *</strong></label>
                                        <input type="number" name="paid_amount" id="paid_amount" step="0.01"
                                            min="0.01" max="{{ str_replace(',', '', $data['current_balance']) }}"
                                            class="form-control" required>
                                        <div class="form-text">Maximum: {{ $data['current_balance'] }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Remaining Balance After Payment</label>
                                        <input type="text" name="balance" id="balance" class="form-control bg-light"
                                            readonly>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Processing Information -->
                            <div class="alert alert-warning mt-3">
                                <h6><strong>Payment Processing Order:</strong></h6>
                                <p class="mb-0">
                                    <small>
                                        • Payments will be applied to oldest invoices first<br>
                                        • Fines will be paid before rent amounts<br>
                                        • Partial payments will be recorded when full invoice amount cannot be covered
                                    </small>
                                </p>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="{{ route('owner.leases.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="button" id="paymentBtn" class="btn btn-primary ml-3" disabled>Process
                                    Payment</button>

                                <input type="submit" id="submitForm" class="d-none" value="Process Payment"
                                    data-key="{{ $stripe_key }}" data-amount="" data-currency="usd" data-locale="auto"
                                    data-name="{{ config('app.name') }}"
                                    data-description="Pay with credit card for lease" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://checkout.stripe.com/checkout.js"></script>
    <script>
        $(document).ready(function() {
            const currentBalanceStr = $("#current_balance").val();
            const currentBalance = parseFloat(currentBalanceStr.replace(/,/g, ''));

            $("#paid_amount").on("input", function() {
                const paidAmount = parseFloat($(this).val()) || 0;
                const remaining = currentBalance - paidAmount;

                if (remaining < 0) {
                    $("#balance").val("0.00");
                    $(this).addClass("is-invalid");
                    $("#paymentBtn").prop("disabled", true);
                } else {
                    $("#balance").val(remaining.toFixed(2));
                    $(this).removeClass("is-invalid");
                    $("#paymentBtn").prop("disabled", false);
                }

                if (paidAmount == 0) {
                    $("#paymentBtn").prop("disabled", true);
                } else {
                    $("#paymentBtn").prop("disabled", false);
                }
            });

            // Initialize balance calculation
            $("#paid_amount").trigger("input");

            $('#paymentBtn').on('click', () => {
                $(this).prop("disabled", true);
                document.getElementById("submitForm").click();
            });

            $(':submit').on('click', function(event) {
                event.preventDefault();
                const price = $('#paid_amount').val();
                $(this).data('amount', price * 100);

                $("#paymentBtn").prop("disabled", true);
                const $button = $(this);
                $form = $button.parents('form');
                const opts = $.extend({}, $button.data(), {
                    email: "{{ auth()->user()->email }}",
                    token: function(result) {
                        $form.append($('<input>').attr({
                            type: 'hidden',
                            name: 'stripe_token',
                            value: result.id
                        })).submit();
                    }
                });
                StripeCheckout.open(opts);
            });
        });
    </script>
@endpush
