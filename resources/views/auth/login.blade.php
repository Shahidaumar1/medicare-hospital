@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="min-vh-100 d-flex align-items-center" style="background: #ebf5ff;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-hospital-alt fa-3x" style="color: #1a56db;"></i>
                            <h3 class="fw-bold mt-2">Welcome Back</h3>
                            <p class="text-muted">Login to your Medicare account</p>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-envelope text-primary"></i>
                                    </span>
                                    <input type="email" name="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="your@email.com"
                                           value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-lock text-primary"></i>
                                    </span>
                                    <input type="password" name="password"
                                           class="form-control" placeholder="••••••••" required>
                                </div>
                            </div>
                            <button type="submit" class="btn w-100 text-white fw-bold py-2"
                                    style="background-color: #1a56db;">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </form>

                        <p class="text-center mt-3 text-muted">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="fw-bold text-decoration-none"
                               style="color: #1a56db;">Register here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection