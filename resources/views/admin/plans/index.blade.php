@extends('layouts.app')
@php
    $title = 'Subscription Plans';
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
        <div class="d-flex justify-content-end mb-2">
            <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">Create Plan</a>
        </div>

        <div class="row">
            <div class="col-md-12">
                @include('partials.alert')
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">Plans List</div>
                    </div>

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

                    <div class="card-body table-responsive p-0" id="card-body">
                        <table class="table table-head-fixed text-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>NAME</th>
                                    <th>PRICE</th>
                                    <th>STATUS</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plans as $plan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $plan->name }}</td>
                                        <td>${{ $plan->price }}</td>
                                        <td>
                                            @if ($plan->active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.plans.edit', $plan->id) }}"
                                                class="btn btn-primary btn-sm">Edit</a>
                                            {{-- <button class="btn btn-danger btn-sm" wire:confirm="Are you sure to delete?"
                                                wire:click="deleteLease({{ $lease->id }})">Delete</button> --}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Records not found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
