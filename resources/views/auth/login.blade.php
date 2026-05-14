@extends('layouts.master')

@section('title', 'Login')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="section-card p-4 p-lg-5">
                <h1 class="h3 mb-2">Welcome back</h1>
                <p class="text-muted mb-4">Sign in to manage leads, listings, and your account.</p>

                <form action="{{ route('auth.save') }}" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Login</button>
                </form>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('auth.register') }}">Create an account</a>
                    <a href="{{ route('auth.password') }}">Change password</a>
                </div>
            </div>
        </div>
    </div>
@endsection
