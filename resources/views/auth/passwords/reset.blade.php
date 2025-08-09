@extends('layouts.auth')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-6 offset-sm-3">

                <div class="card">
                    <h2 class="card-header">Reset Your Password</h2>
                    <div class="card-body">

                        @include('partials.alert')
                        @include('partials.errors')

                        {{-- <p>Enter the code you received via email, your email address, and your new password.</p> --}}

                        <form action="{{ route('password.update') }}" method="post">
                            @csrf

                            {{-- <div class="form-group">
                                <label for="token">Token</label>
                                <input type="text" class="form-control "
                                    name="token" placeholder="Token" value="{{ old('token', $token ?? '') }}">
                            </div> --}}
                            <input type="hidden" name="token" value="{{ $token }}">

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" aria-describedby="emailHelp" placeholder="Email"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <br>

                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    name="password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="pass_confirm">Repeat New Password</label>
                                <input type="password" class="form-control" name="password_confirmation">
                            </div>

                            <br>

                            <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
