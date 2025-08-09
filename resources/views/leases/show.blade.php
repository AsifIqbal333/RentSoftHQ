@extends('layouts.app')
@php
    $title = 'Show Lease';
@endphp
@section('title', $title)

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-sm-offset-1">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mt-3">
                            <button type="button" id="print" onclick="window.print();" class="btn btn-primary">
                                <i class="ace-icon fa fa-print"></i>
                                Print
                            </button>
                        </div>
                    </div>
                    <div class="col-md-8 text-right mt-3">
                        <a href="{{ route(route_name() . '.leases.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="widget-box">
                    <div class="widget-header widget-header-large">
                        <h3 class="widget-title grey lighter">
                            <i class="ace-icon fa fa-home green"></i>
                            Leases Management
                        </h3>

                        <div class="widget-toolbar no-border invoice-info">
                            <span class="invoice-info-label">Lease ID #</span>
                            <span class="red">
                                {{ $lease->id }}
                            </span>

                            <br>
                            <span class="invoice-info-label">Date:</span>
                            <span class="blue">{{ now()->format('m-d-Y h:i:sa') }}</span>
                        </div>
                    </div>

                    <style>
                        @media print {
                            body * {
                                visibility: hidden;
                            }

                            .widget-box * {
                                visibility: visible;
                            }
                        }
                    </style>

                    <div class="widget-body">
                        <div class="widget-main padding-24">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-xs-11 label label-lg label-info arrowed-in arrowed-right">
                                            <b>Property Info</b>
                                        </div>
                                    </div>

                                    <div>
                                        <ul class="list-unstyled spaced">
                                            <li>
                                                <i class="ace-icon fa fa-caret-right blue"></i>
                                                Type:
                                                <b class="red">{{ $lease->property?->type ?? '-' }}</b>
                                            </li>
                                            <li>
                                                <i class="ace-icon fa fa-caret-right blue"></i>
                                                Address:
                                                <b class="red">{{ $lease->property?->location ?? '-' }}</b>
                                            </li>
                                            <li>
                                                <i class="ace-icon fa fa-caret-right blue"></i>
                                                Rate:
                                                <b class="red">{{ $lease->property?->rent ?? '-' }}</b>
                                            </li>
                                            <li>
                                                <i class="ace-icon fa fa-caret-right blue"></i>
                                                Status:
                                                <b class="red">{{ $lease->property?->status ?? '-' }}</b>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-xs-11 label label-lg label-success arrowed-in arrowed-right">
                                            <b>Tenant Info</b>
                                        </div>
                                    </div>

                                    <div>
                                        <ul class="list-unstyled spaced">
                                            <li>
                                                <i class="ace-icon fa fa-caret-right green"></i>Name:
                                                {{ $lease->tenant?->fullname ?? '-' }}
                                            </li>
                                            <li>
                                                <i class="ace-icon fa fa-caret-right green"></i>Phone:
                                                {{ $lease->tenant?->phone_number ?? '-' }}
                                            </li>
                                            <li>
                                                <i class="ace-icon fa fa-caret-right green"></i>Email:
                                                {{ $lease->tenant?->email ?? '-' }}
                                            </li>
                                            <li>
                                                <i class="ace-icon fa fa-caret-right green"></i>Address:
                                                {{ $lease->tenant?->address ?? '-' }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- /.row -->

                            <div class="space"></div>

                            <div>
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="center">#</th>
                                            <th>Rate</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Status</th>
                                            <th>Payment Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td class="center">{{ $lease->id }}</td>
                                            <td>{{ $lease->amount }}</td>
                                            <td>
                                                {{ $lease->started_at->format('m-d-Y') }}
                                            </td>
                                            <td>
                                                @if ($lease->ended_at)
                                                    {{ $lease->ended_at->format('m-d-Y') }}
                                                @else
                                                    {{ $lease->end_date }}
                                                @endif
                                            </td>
                                            <td>{{ $lease->active ? 'Active' : 'Disable' }}</td>
                                            {{-- <td>{{ $lease->payment_status }}</td> --}}
                                            <td>-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
