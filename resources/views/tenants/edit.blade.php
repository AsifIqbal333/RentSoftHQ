@extends('layouts.app')
@php
    $title = 'Edit Tenant';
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
        @include('partials.alert')
        <div class="row">
            <div class="col-sm-6 offset-sm-3">
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">{{ $title }}</div>
                    </div>
                    <div class="card-body">
                        <form name="form" method="POST" action="{{ route(route_name() . '.tenants.update', $tenant) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" name="first_name" id="first_name"
                                    value="{{ old('first_name', $tenant->first_name) }}"
                                    class="form-control @error('first_name') is-invalid @enderror" placeholder="First Name">
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" name="last_name" id="last_name"
                                    value="{{ old('last_name', $tenant->last_name) }}"
                                    class="form-control @error('last_name') is-invalid @enderror" placeholder="Last Name">
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone_number" id="phone_number"
                                    value="{{ old('phone_number', $tenant->phone_number) }}"
                                    class="form-control @error('phone_number') is-invalid @enderror"
                                    placeholder="Phone Number">
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', $tenant->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" name="address" id="address"
                                    value="{{ old('address', $tenant->address) }}"
                                    class="form-control @error('address') is-invalid @enderror" placeholder="Address">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control @error('active') is-invalid @enderror">
                                    <option value="">Choose status</option>
                                    <option value="1" @selected(old('active', $tenant->active) == '1')>Active</option>
                                    <option value="0" @selected(old('active', $tenant->active) == '0')>Disable</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Image</label>
                                <img id="upload_img" src="{{ asset($tenant->image) }}" style="width: 100px;height: 100px;"
                                    class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Upload Image</label>
                                <input type="file" name="image" id="image" value="{{ old('image') }}"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- driving licence -->
                            <div class="form-group">
                                <label>Driving Licence</label>
                                <img id="driving_licence_img" src="{{ asset($tenant->driving_licence) }}"
                                    style="width: 100px;height: 100px;" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Upload Driving Licence</label>
                                <input type="file" name="driving_licence" id="driving_licence"
                                    value="{{ old('driving_licence') }}"
                                    class="form-control @error('driving_licence') is-invalid @enderror">
                                @error('driving_licence')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
