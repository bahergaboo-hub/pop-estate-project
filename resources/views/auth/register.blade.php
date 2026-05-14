@extends('layouts.master')

@section('title', 'Register')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="section-card p-4 p-lg-5">
                <h1 class="h3 mb-2">Create your account</h1>
                <p class="text-muted mb-4">Buyers, agents, and admins can register here.</p>

                <form action="{{ route('auth.save') }}" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="action" value="register">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 mt-4">Register</button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('auth.login') }}">Already have an account?</a>
                </div>
            </div>
        </div>
    </div>
@endsection
