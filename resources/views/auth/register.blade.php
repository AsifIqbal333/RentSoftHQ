@extends('layouts.auth')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-6 offset-sm-3 mt-5">

                <div class="card">
                    <h2 class="card-header">Register</h2>
                    <div class="card-body">

                        @include('partials.alert')
                        @include('partials.errors')

                        <form action="{{ route('register') }}" method="post">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ request()->get('plan') }}">

                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="test" class="form-control @error('name') is-invalid @enderror"
                                    name="name" placeholder="Name" value="{{ old('name') }}">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" aria-describedby="emailHelp" placeholder="Email"
                                    value="{{ old('email') }}">
                                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone
                                    else.</small>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="username">Username</label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror"
                                    name="username" placeholder="Username" value="{{ old('username') }}">
                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                                    autocomplete="off">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="pass_confirm">Repeat Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Repeat Password" autocomplete="off">
                            </div>

                            <br>

                            <button type="submit" class="btn btn-primary btn-block">Register</button>
                        </form>


                        <hr>

                        <p>Already registered? <a href="{{ route('login') }}">Sign In</a></p>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
