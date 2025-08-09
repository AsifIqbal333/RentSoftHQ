@extends('layouts.auth')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-6 offset-sm-3 mt-5">

                <div class="card">
                    <h2 class="card-header">Login</h2>
                    <div class="card-body">
                        @include('partials.alert')
                        @include('partials.errors')
                        <form action="{{ route('login') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="login">Email or username</label>
                                <input type="text" class="form-control @error('email') is-invalid @enderror"
                                    name="email" placeholder="Email or username">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="login">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    name="password" placeholder="Password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-check">
                                <label class="form-check-label">
                                    <input type="checkbox" name="remember" class="form-check-input"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    Remember Me
                                </label>
                            </div>

                            <br>

                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </form>
                        <hr>

                        <p><a href="{{ route('register') }}">Need an account?</a></p>

                        <p><a href="{{ route('password.request') }}">Forget your password?</a></p>


                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
