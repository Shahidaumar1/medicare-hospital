@extends('layouts.app')
@section('title', 'About Us')
@section('content')

{{-- Hero --}}
<section style="background: linear-gradient(135deg, #1a56db, #1e429f);" class="py-5 text-white">
    <div class="container text-center py-3">
        <h1 class="fw-bold display-5">About MediCare Hospital</h1>
        <p class="lead text-white-50">Pakistan's most trusted hospital chain since 2005</p>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center hover-card">
                    <i class="fas fa-bullseye fa-3x mb-3" style="color:#1a56db;"></i>
                    <h4 class="fw-bold">Our Mission</h4>
                    <p class="text-muted">To provide affordable, world-class healthcare to every Pakistani, regardless of their background.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center hover-card">
                    <i class="fas fa-eye fa-3x mb-3" style="color:#1a56db;"></i>
                    <h4 class="fw-bold">Our Vision</h4>
                    <p class="text-muted">To become South Asia's leading hospital chain with 100+ branches by 2030.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-center hover-card">
                    <i class="fas fa-heart fa-3x mb-3" style="color:#1a56db;"></i>
                    <h4 class="fw-bold">Our Values</h4>
                    <p class="text-muted">Compassion, integrity, excellence and innovation drive everything we do.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="py-5" style="background: linear-gradient(135deg, #1a56db, #1e429f);">
    <div class="container">
        <div class="row text-white text-center g-4">
            <div class="col-6 col-md-3">
                <h2 class="fw-bold display-5">500+</h2>
                <p class="text-white-50">Expert Doctors</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="fw-bold display-5">50K+</h2>
                <p class="text-white-50">Happy Patients</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="fw-bold display-5">20+</h2>
                <p class="text-white-50">Branches</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="fw-bold display-5">18+</h2>
                <p class="text-white-50">Years Experience</p>
            </div>
        </div>
    </div>
</section>

{{-- Branches --}}
<section class="py-5" style="background:#f8faff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title">Our Branches</h2>
            <p class="text-muted mt-3">Find us across major cities of Pakistan</p>
        </div>
        <div class="row g-4">
            @php
            $branches = [
                ['city' => 'Lahore', 'address' => 'Main Boulevard, Gulberg III', 'phone' => '+92 42 1234567', 'icon' => 'fa-building'],
                ['city' => 'Karachi', 'address' => 'Clifton Block 5, Karachi', 'phone' => '+92 21 1234567', 'icon' => 'fa-building'],
                ['city' => 'Islamabad', 'address' => 'Blue Area, F-7 Markaz', 'phone' => '+92 51 1234567', 'icon' => 'fa-building'],
                ['city' => 'Faisalabad', 'address' => 'Peoples Colony, D-Ground', 'phone' => '+92 41 1234567', 'icon' => 'fa-building'],
            ];
            @endphp
            @foreach($branches as $branch)
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 hover-card">
                    <i class="fas {{ $branch['icon'] }} fa-2x mb-3" style="color:#1a56db;"></i>
                    <h5 class="fw-bold">{{ $branch['city'] }}</h5>
                    <p class="text-muted small mb-1">
                        <i class="fas fa-map-marker-alt me-1"></i>{{ $branch['address'] }}
                    </p>
                    <p class="text-muted small">
                        <i class="fas fa-phone me-1"></i>{{ $branch['phone'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection