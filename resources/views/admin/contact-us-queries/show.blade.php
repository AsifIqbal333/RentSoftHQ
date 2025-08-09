@extends('layouts.app')
@php
    $title = 'Contact Us Query';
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
        <div class="row">
            <div class="col-sm-12">
                <div class="d-flex align-items-center justify-content-between mb-3 mt-3">
                    <button type="button" id="print" onclick="window.print();" class="btn btn-primary">
                        <i class="fas fa-print"></i>
                        Print
                    </button>
                    <div class="">
                        <a href="{{ route('admin.contact-us-queries.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-purple text-white">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="card-title mb-0">
                                    Contact Query
                                </h3>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="tenant-info">
                                    <span class="info-label">ID #</span>
                                    <span class="badge bg-light text-dark fs-6">{{ $query->id }}</span>
                                    <br>
                                    <span class="info-label">Date:</span>
                                    <span class="text-light">{{ $query->created_at->format('m-d-Y h:i:s A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body printable-content">
                        <div class="row">
                            {{-- Basic Info Section --}}
                            <div class="col-lg-6 mb-4">
                                <div class="info-section">
                                    <div class="section-header mb-2">
                                        <h5 class="mb-0">
                                            Basic Information
                                        </h5>
                                    </div>
                                    <div class="section-content">
                                        <ul class="list-unstyled info-list">
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Name:</span>
                                                <span class="info-value">{{ $query->name }}</span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Email Address:</span>
                                                <span class="info-value">{{ $query->email }}</span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Phone Number:</span>
                                                <span class="info-value">
                                                    @if ($query->phone)
                                                        <a href="tel:{{ $query->phone }}" class="text-decoration-none">
                                                            {{ $query->phone }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Subject:</span>
                                                <span class="info-value">{{ $query->subject }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Images Section --}}
                        <div class="row">
                            <div class="col-12">
                                <div class="info-section">
                                    <div class="section-header mb-2">
                                        <h5 class="mb-0">
                                            Message
                                        </h5>
                                    </div>
                                    <div class="section-content">
                                        <div class="row">
                                            <div class="col-12">
                                                {{ $query->message }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
