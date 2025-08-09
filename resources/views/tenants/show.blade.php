@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="d-flex align-items-center justify-content-between mb-3 mt-3">
                    <div class="">
                        <div class="">
                            <button type="button" id="print" onclick="window.print();" class="btn btn-primary">
                                <i class="fas fa-print"></i>
                                Print
                            </button>
                            <a href="{{ route(route_name() . '.tenants.edit', $tenant->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                                Edit
                            </a>
                        </div>
                    </div>
                    <div class="">
                        <a href="{{ route(route_name() . '.tenants.index') }}" class="btn btn-secondary">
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
                                    <i class="fas fa-user text-white"></i>
                                    Tenant Management
                                </h3>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="tenant-info">
                                    <span class="info-label">Tenant ID #</span>
                                    <span class="badge bg-light text-dark fs-6">{{ $tenant->id }}</span>
                                    <br>
                                    <span class="info-label">Date:</span>
                                    <span class="text-light">{{ now()->format('m-d-Y h:i:s A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body printable-content">
                        <div class="row">
                            {{-- Basic Info Section --}}
                            <div class="col-lg-6 mb-4">
                                <div class="info-section">
                                    <div class="section-header bg-info text-white">
                                        <h5 class="mb-0">
                                            <i class="fas fa-info-circle"></i>
                                            Basic Information
                                        </h5>
                                    </div>
                                    <div class="section-content">
                                        <ul class="list-unstyled info-list">
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Full Name:</span>
                                                <span class="info-value">{{ $tenant->full_name }}</span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">First Name:</span>
                                                <span class="info-value">{{ $tenant->first_name }}</span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Last Name:</span>
                                                <span class="info-value">{{ $tenant->last_name }}</span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Phone Number:</span>
                                                <span class="info-value">
                                                    @if ($tenant->phone_number)
                                                        <a href="tel:{{ $tenant->phone_number }}"
                                                            class="text-decoration-none">
                                                            {{ $tenant->phone_number }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-primary"></i>
                                                <span class="info-label">Status:</span>
                                                <span class="badge {{ $tenant->active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ ucfirst($tenant->active ? 'active' : 'disable') }}
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Contact Info Section --}}
                            <div class="col-lg-6 mb-4">
                                <div class="info-section">
                                    <div class="section-header bg-success text-white">
                                        <h5 class="mb-0">
                                            <i class="fas fa-address-book"></i>
                                            Contact Information
                                        </h5>
                                    </div>
                                    <div class="section-content">
                                        <ul class="list-unstyled info-list">
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-success"></i>
                                                <span class="info-label">Email:</span>
                                                <span class="info-value">
                                                    @if ($tenant->email)
                                                        <a href="mailto:{{ $tenant->email }}" class="text-decoration-none">
                                                            {{ $tenant->email }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Not provided</span>
                                                    @endif
                                                </span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-success"></i>
                                                <span class="info-label">Address:</span>
                                                <span class="info-value">
                                                    {{ $tenant->address ?? 'Not provided' }}
                                                </span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-success"></i>
                                                <span class="info-label">Registration Date:</span>
                                                <span class="info-value">
                                                    {{ $tenant->created_at->format('F d, Y') }}
                                                </span>
                                            </li>
                                            <li class="info-item">
                                                <i class="fas fa-caret-right text-success"></i>
                                                <span class="info-label">Last Updated:</span>
                                                <span class="info-value">
                                                    {{ $tenant->updated_at->format('F d, Y') }}
                                                </span>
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
                                    <div class="section-header bg-warning text-dark">
                                        <h5 class="mb-0">
                                            <i class="fas fa-images"></i>
                                            Documents & Images
                                        </h5>
                                    </div>
                                    <div class="section-content">
                                        <div class="row">
                                            {{-- Profile Image --}}
                                            <div class="col-md-6 mb-3">
                                                <h6 class="fw-bold">
                                                    <i class="fas fa-user-circle text-primary"></i>
                                                    Profile Image
                                                </h6>
                                                <div class="image-container">
                                                    @if ($tenant->image)
                                                        <img src="{{ asset($tenant->image) }}" alt="Profile Image"
                                                            class="img-fluid rounded shadow-sm clickable-image"
                                                            data-bs-toggle="modal" data-bs-target="#profileImageModal"
                                                            style="max-width: 300px; max-height: 300px; object-fit: cover; cursor: pointer;">
                                                        <div class="mt-2">
                                                            <a href="{{ asset($tenant->image) }}" target="_blank"
                                                                class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-external-link-alt"></i>
                                                                View Full Size
                                                            </a>
                                                        </div>
                                                    @else
                                                        <div class="no-image-placeholder">
                                                            <i class="fas fa-user fa-5x text-muted"></i>
                                                            <p class="text-muted mt-2">No profile image available</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- Driving Licence --}}
                                            <div class="col-md-6 mb-3">
                                                <h6 class="fw-bold">
                                                    <i class="fas fa-id-card text-success"></i>
                                                    Driving Licence
                                                </h6>
                                                <div class="image-container">
                                                    @if ($tenant->driving_licence)
                                                        <img src="{{ asset($tenant->driving_licence) }}"
                                                            alt="Driving Licence"
                                                            class="img-fluid rounded shadow-sm clickable-image"
                                                            data-bs-toggle="modal" data-bs-target="#licenceImageModal"
                                                            style="max-width: 300px; max-height: 300px; object-fit: cover; cursor: pointer;">
                                                        <div class="mt-2">
                                                            <a href="{{ asset($tenant->driving_licence) }}"
                                                                target="_blank" class="btn btn-sm btn-outline-success">
                                                                <i class="fas fa-external-link-alt"></i>
                                                                View Full Size
                                                            </a>
                                                        </div>
                                                    @else
                                                        <div class="no-image-placeholder">
                                                            <i class="fas fa-id-card fa-5x text-muted"></i>
                                                            <p class="text-muted mt-2">No driving licence available</p>
                                                        </div>
                                                    @endif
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
    </div>

    {{-- Profile Image Modal --}}
    @if ($tenant->image)
        <div class="modal fade" id="profileImageModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $tenant->full_name }} - Profile Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset($tenant->image) }}" alt="Profile Image" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Driving Licence Modal --}}
    @if ($tenant->driving_licence)
        <div class="modal fade" id="licenceImageModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $tenant->full_name }} - Driving Licence</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset($tenant->driving_licence) }}" alt="Driving Licence" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection


@push('styles')
    <style>
        .bg-purple {
            background-color: #6f42c1 !important;
        }

        .info-section {
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .section-header {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .section-content {
            padding: 1rem;
        }

        .info-list {
            margin: 0;
        }

        .info-item {
            display: flex;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item i {
            margin-right: 0.5rem;
            width: 16px;
        }

        .info-label {
            font-weight: 600;
            margin-right: 0.5rem;
            min-width: 120px;
        }

        .info-value {
            color: #dc3545;
            font-weight: 500;
        }

        .tenant-info .info-label {
            font-size: 0.875rem;
        }

        .image-container {
            border: 2px dashed #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            text-align: center;
            transition: border-color 0.15s ease-in-out;
        }

        .image-container:hover {
            border-color: #6f42c1;
        }

        .no-image-placeholder {
            padding: 2rem;
            color: #6c757d;
        }

        .clickable-image {
            transition: transform 0.2s ease-in-out;
        }

        .clickable-image:hover {
            transform: scale(1.05);
        }

        @media print {
            body * {
                visibility: hidden;
            }

            .printable-content,
            .printable-content * {
                visibility: visible;
            }

            .printable-content {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .btn,
            .modal,
            .no-print {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
@endpush
