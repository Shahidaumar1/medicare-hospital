@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="min-vh-100 d-flex align-items-center py-5" style="background: #ebf5ff;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-user-plus fa-3x" style="color: #1a56db;"></i>
                            <h3 class="fw-bold mt-2">Create Account</h3>
                            <p class="text-muted">Join Medicare Hospital today</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-user text-primary"></i>
                                    </span>
                                    <input type="text" name="name"
                                           class="form-control" placeholder="Ahmed Ali"
                                           value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-envelope text-primary"></i>
                                    </span>
                                    <input type="email" name="email"
                                           class="form-control" placeholder="your@email.com"
                                           value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-phone text-primary"></i>
                                    </span>
                                    <input type="text" name="phone"
                                           class="form-control" placeholder="+92 300 1234567"
                                           value="{{ old('phone') }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-lock text-primary"></i>
                                    </span>
                                    <input type="password" name="password"
                                           class="form-control" placeholder="Min 8 characters" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-lock text-primary"></i>
                                    </span>
                                    <input type="password" name="password_confirmation"
                                           class="form-control" placeholder="Repeat password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn w-100 text-white fw-bold py-2"
                                    style="background-color: #1a56db;">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </form>

                        <p class="text-center mt-3 text-muted">
                            Already have an account?
                            <a href="{{ route('login') }}" class="fw-bold text-decoration-none"
                               style="color: #1a56db;">Login here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection