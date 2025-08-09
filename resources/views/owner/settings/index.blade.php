@extends('layouts.app')
@php
    $title = 'Site Settings';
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
                @include('partials.alert')
                <div class="card">
                    <div class="card-header bg-purple text-white">
                        <div class="card-header-title">{{ $title }}</div>
                    </div>
                    <div class="card-body">
                        <form name="form" method="POST" action="{{ route('owner.settings.store') }}"
                            enctype="multipart/form-data">
                            @csrf

                            @foreach ($settings as $item)
                                <div class="form-group">
                                    <label>{{ $item['label'] }}</label>
                                    <input type="text" name="{{ $item['key'] }}"
                                        value="{{ old($item['key'], setting($item['key'])) }}"
                                        class="form-control @error($item['key']) is-invalid @enderror"
                                        placeholder="{{ $item['label'] }}">
                                    @error($item['key'])
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach


                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
