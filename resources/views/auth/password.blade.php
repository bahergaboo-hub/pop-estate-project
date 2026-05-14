@extends('layouts.master')

@section('title', 'Change Password')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="section-card p-4 p-lg-5">
                <h1 class="h3 mb-2">Change password</h1>
                <p class="text-muted mb-4">Verify your old password before creating a new one.</p>

                <form action="{{ route('auth.save') }}" method="POST">
                    {{ csrf_field() }}
                    <input type="hidden" name="action" value="password">
                    <div class="mb-3">
                        <label class="form-label">Old password</label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Update password</button>
                </form>
            </div>
        </div>
    </div>
@endsection
