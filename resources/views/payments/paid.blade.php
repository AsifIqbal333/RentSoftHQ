@extends('layouts.app')

@php
    $title = 'Paid Payments';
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
                                    <th>LEASE ID</th>
                                    <th>TENANT</th>
                                    <th>PROPERTY</th>
                                    <th>LOCATION</th>
                                    <th>PAID AMOUNT</th>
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
                        data: "owner"
                    },
                    {
                        data: "lease_id"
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
                        data: "rent_amount"
                    },
                ]
            } else {
                columns = [{
                        data: "lease_id"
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
                        data: "rent_amount"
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
