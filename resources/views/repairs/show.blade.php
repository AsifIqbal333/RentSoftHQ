@extends('layouts.app')
@php
    $title = 'Show Repair Request';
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
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-purple text-white d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle"></i> Repair Request #{{ $repairRequest->id }}
                            <span class="badge {{ $repairRequest->status_badge }} ml-2">
                                {{ $repairRequest->status_text }}
                            </span>
                        </h5>
                        <div class="btn-group">
                            @if (!auth()->user()->isOwner())
                                <a href="{{ route('tenant.repairs.edit', $repairRequest->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit Request
                                </a>
                            @endif

                            <a href="{{ route(route_name() . '.repairs.index') }}"
                                class="btn btn-outline-secondary text-white">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @include('partials.alert')

                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-user"></i> Contact Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Name:</strong></td>
                                        <td>{{ $repairRequest->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><a href="mailto:{{ $repairRequest->email }}">{{ $repairRequest->email }}</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone:</strong></td>
                                        <td><a href="tel:{{ $repairRequest->phone }}">{{ $repairRequest->phone }}</a></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Preferred Contact Message:</strong></td>
                                        <td class="text-capitalize">{{ $repairRequest->preferred_contact_method }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-clock"></i> Request Details</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Status:</strong></td>

                                        <td>
                                            <span class="badge {{ $repairRequest->status_badge }}">
                                                {{ $repairRequest->status_text }}
                                            </span>
                                            @if (auth()->user()->isOwner())
                                                <div class="dropdown d-inline-block ml-2">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                        type="button" data-toggle="dropdown">
                                                        Change
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <form
                                                            action="{{ route('owner.repairs.updateStatus', $repairRequest->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" name="status" value="pending"
                                                                class="dropdown-item {{ $repairRequest->status === 'pending' ? 'active' : '' }}">
                                                                <i class="fas fa-clock text-warning"></i> Pending
                                                            </button>
                                                            <button type="submit" name="status" value="in_progress"
                                                                class="dropdown-item {{ $repairRequest->status === 'in_progress' ? 'active' : '' }}">
                                                                <i class="fas fa-cog text-info"></i> In Progress
                                                            </button>
                                                            <button type="submit" name="status" value="completed"
                                                                class="dropdown-item {{ $repairRequest->status === 'completed' ? 'active' : '' }}">
                                                                <i class="fas fa-check text-success"></i> Completed
                                                            </button>
                                                            <button type="submit" name="status" value="cancelled"
                                                                class="dropdown-item {{ $repairRequest->status === 'cancelled' ? 'active' : '' }}">
                                                                <i class="fas fa-times text-danger"></i> Cancelled
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Property:</strong></td>
                                        <td class="text-capitalize">
                                            {{ $repairRequest->property?->house_no . '-' . $repairRequest->property?->location }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Created:</strong></td>
                                        <td>{{ $repairRequest->created_at->format('M d, Y \a\t g:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Updated:</strong></td>
                                        <td>{{ $repairRequest->updated_at->format('M d, Y \a\t g:i A') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h5><i class="fas fa-clipboard-list"></i> Repair Description</h5>
                            <div class="p-3 bg-light rounded">
                                {{ $repairRequest->description }}
                            </div>
                        </div>

                        @if ($repairRequest->files->count() > 0)
                            <hr>
                            <div class="mb-4">
                                <h5><i class="fas fa-paperclip"></i> Attached Files ({{ $repairRequest->files->count() }})
                                </h5>
                                <div class="row">
                                    @foreach ($repairRequest->files as $file)
                                        <div class="col-md-4 mb-3">
                                            <div class="card">
                                                <div class="card-body p-2">
                                                    @if ($file->isImage())
                                                        <img src="{{ $file->url }}" class="img-fluid rounded mb-2"
                                                            style="max-height: 200px; width: 100%; object-fit: cover;"
                                                            data-toggle="modal"
                                                            data-target="#imageModal{{ $file->id }}"
                                                            style="cursor: pointer;">
                                                    @else
                                                        <div class="text-center p-3 bg-light rounded mb-2">
                                                            <i class="fas fa-video fa-3x text-muted"></i>
                                                            <p class="mb-0 mt-2 small">{{ $file->original_name }}</p>
                                                        </div>
                                                    @endif
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small class="text-muted">{{ $file->file_size_human }}</small>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ $file->url }}" target="_blank"
                                                                class="btn btn-outline-primary btn-sm">
                                                                <i class="fas fa-external-link-alt"></i>
                                                            </a>
                                                            <a href="{{ $file->url }}"
                                                                download="{{ $file->original_name }}"
                                                                class="btn btn-outline-success btn-sm">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Image Modal -->
                                        @if ($file->isImage())
                                            <div class="modal fade" id="imageModal{{ $file->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">{{ $file->original_name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                <span>&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <img src="{{ $file->url }}" class="img-fluid">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <a href="{{ $file->url }}"
                                                                download="{{ $file->original_name }}"
                                                                class="btn btn-success">
                                                                <i class="fas fa-download"></i> Download
                                                            </a>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <hr>
                            <div class="text-center py-4">
                                <i class="fas fa-file fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No files attached to this request</h6>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
