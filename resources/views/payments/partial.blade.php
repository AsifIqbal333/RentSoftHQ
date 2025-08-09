@extends('layouts.app')

@php
    $title = 'Partials Payments';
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

    <div class="container">
        <div class="row mt-4">
            <div class="col-md-12">
                @include('partials.alert')
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">{{ $title }} List</div>
                    </div>

                    <div class="card-body table-responsive" id="card-body">
                        <table id="paid_payment" class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <x-owner-th />
                                    <th>ID</th>
                                    <th>TENANT</th>
                                    <th>PROPERTY</th>
                                    <th>LOCATION</th>
                                    <th>PAID AMOUNT</th>
                                    <th>BALANCE</th>
                                    <th>PAID DATE</th>
                                </tr>
                            </thead>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let columns = [];
            if ("{{ is_admin() }}") {
                columns = [{
                        data: "id"
                    },
                    {
                        data: "owner"
                    },
                    {
                        data: "tenant"
                    },
                    {
                        data: "property"
                    },
                    {
                        data: "location"
                    },
                    {
                        data: "paid_amount"
                    },
                    {
                        data: "balance"
                    },
                    {
                        data: "paid_at"
                    },
                ]
            } else {
                columns = [{
                        data: "id"
                    },
                    {
                        data: "tenant"
                    },
                    {
                        data: "property"
                    },
                    {
                        data: "location"
                    },
                    {
                        data: "paid_amount"
                    },
                    {
                        data: "balance"
                    },
                    {
                        data: "paid_at"
                    },
                ]
            }

            $('#paid_payment').DataTable({
                data: @json($payments),
                responsive: true,
                lengthMenu: [
                    [10, 30, -1],
                    [10, 30, "All"]
                ],
                bProcessing: true,
                scrollY: "400px",
                scrollCollapse: true,
                columns: columns,
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                paging: true,
                searching: true

            });
        });
    </script>
@endpush
