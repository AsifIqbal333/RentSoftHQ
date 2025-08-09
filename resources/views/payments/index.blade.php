@extends('layouts.app')

@php
    $title = 'All Payments';
@endphp
@section('title', $title)

@push('styles')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .card-body * {
                visibility: visible;
            }
        }
    </style>
@endpush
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

    @livewire('payments.all')

@endsection
