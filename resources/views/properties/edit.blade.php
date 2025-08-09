@extends('layouts.app')
@php
    $title = 'Edit Property';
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
            <div class="col-sm-6 offset-sm-3">
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">{{ $title }}</div>
                    </div>
                    <div class="card-body">
                        <form name="form" method="POST"
                            action="{{ route(route_name() . '.properties.update', $property) }}"
                            enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="form-group">
                                <label>Property</label>
                                <input type="text" name="house_no" id="house_no"
                                    value="{{ old('house_no', $property->house_no) }}"
                                    class="form-control @error('house_no') is-invalid @enderror" placeholder="Property">
                                @error('house_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Type</label>
                                <select name="type" class="form-control @error('type') is-invalid @enderror">
                                    <option value="">Choose type</option>
                                    <option value="Residential"
                                        {{ old('type', $property->type->value) == 'Residential' ? 'selected' : '' }}>
                                        Residential
                                    </option>
                                    <option value="Commercial"
                                        {{ old('type', $property->type->value) == 'Commercial' ? 'selected' : '' }}>
                                        Commercial
                                    </option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Location</label>
                                <input type="text" name="location" id="location"
                                    value="{{ old('location', $property->location) }}"
                                    class="form-control @error('location') is-invalid @enderror" placeholder="Location">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Note</label>
                                <input type="text" name="note" id="note"
                                    value="{{ old('note', $property->note) }}"
                                    class="form-control @error('note') is-invalid @enderror" placeholder="Note">
                                @error('note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Rent</label>
                                <input type="text" name="rent" id="rent"
                                    value="{{ old('rent', $property->rent) }}"
                                    class="form-control @error('rent') is-invalid @enderror" placeholder="Rent">
                                @error('rent')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Image</label>
                                <img id="upload_img" src="{{ asset($property->image) }}"
                                    style="width: 100px;height: 100px;" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Upload Image</label>
                                <input type="file" name="image" id="image" value="{{ old('image') }}"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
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
