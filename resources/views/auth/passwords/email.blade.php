@extends('layouts.auth')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-6 offset-sm-3 mt-5">

                <div class="card">
                    <h2 class="card-header">Forgot Your Password?</h2>
                    <div class="card-body">

                        @include('partials.alert')
                        @include('partials.errors')

                        <p>No problem! Enter your email below and we will send instructions to reset your password.</p>

                        <form action="{{ route('password.email') }}" method="post">
                            @csrf

                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" aria-describedby="emailHelp" placeholder="Email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <br>

                            <button type="submit" class="btn btn-primary btn-block">Send Password Reset Link</button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
