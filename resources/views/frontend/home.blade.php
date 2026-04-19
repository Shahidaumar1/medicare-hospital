@extends('layouts.app')
@section('title', 'Home')
@section('content')

{{-- Hero Section --}}
<section style="background: linear-gradient(135deg, #1a56db, #1e429f); min-height: 90vh;"
         class="d-flex align-items-center text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <span class="badge bg-white text-primary fw-semibold mb-3 px-3 py-2">
                    🏥 Pakistan's Leading Hospital Chain
                </span>
                <h1 class="display-4 fw-bold mb-3">
                    Your Health Is Our <br><span style="color: #93c5fd;">Top Priority</span>
                </h1>
                <p class="lead text-white-75 mb-4">
                    World-class healthcare with experienced doctors, modern facilities,
                    and compassionate care — available 24/7 across all our branches.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('register') }}"
                       class="btn btn-light text-primary fw-bold px-4 py-2">
                        <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                    </a>
                    <a href="#services"
                       class="btn btn-outline-light fw-bold px-4 py-2">
                        <i class="fas fa-info-circle me-2"></i>Our Services
                    </a>
                </div>
                <div class="row mt-5 g-3">
                    <div class="col-4 text-center">
                        <h3 class="fw-bold">500+</h3>
                        <small class="text-white-50">Doctors</small>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="fw-bold">50K+</h3>
                        <small class="text-white-50">Patients</small>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="fw-bold">20+</h3>
                        <small class="text-white-50">Branches</small>
                    </div>
                </div>
            </div>
            <div class="col-md-5 text-center d-none d-md-block">
                <i class="fas fa-hospital fa-10x" style="opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</section>

{{-- Services Section --}}
<section id="services" class="py-5" style="background: #f8faff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Services</h2>
            <p class="text-muted">Comprehensive healthcare services for you and your family</p>
        </div>
        <div class="row g-4">
            @php
            $services = [
                ['icon' => 'fa-heartbeat', 'title' => 'Cardiology', 'desc' => 'Expert heart care and treatment'],
                ['icon' => 'fa-brain', 'title' => 'Neurology', 'desc' => 'Advanced brain and nerve treatment'],
                ['icon' => 'fa-bone', 'title' => 'Orthopedics', 'desc' => 'Bone and joint specialists'],
                ['icon' => 'fa-baby', 'title' => 'Pediatrics', 'desc' => 'Specialized care for children'],
                ['icon' => 'fa-eye', 'title' => 'Ophthalmology', 'desc' => 'Complete eye care services'],
                ['icon' => 'fa-tooth', 'title' => 'Dental Care', 'desc' => 'Full dental treatments'],
            ];
            @endphp
            @foreach($services as $service)
            <div class="col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100 rounded-4 text-center p-4
                            hover-card">
                    <div class="mb-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                             style="width:70px;height:70px;background:#ebf5ff;">
                            <i class="fas {{ $service['icon'] }} fa-2x" style="color:#1a56db;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">{{ $service['title'] }}</h5>
                    <p class="text-muted small">{{ $service['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <h2 class="fw-bold mb-3">Why Choose MediCare?</h2>
                <div class="d-flex mb-3">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color:#1a56db;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold">24/7 Emergency Services</h6>
                        <p class="text-muted small mb-0">Round the clock emergency care available at all branches.</p>
                    </div>
                </div>
                <div class="d-flex mb-3">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color:#1a56db;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold">Expert Doctors</h6>
                        <p class="text-muted small mb-0">500+ specialist doctors with international qualifications.</p>
                    </div>
                </div>
                <div class="d-flex mb-3">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color:#1a56db;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold">Modern Equipment</h6>
                        <p class="text-muted small mb-0">Latest medical technology for accurate diagnosis.</p>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-check-circle fa-2x" style="color:#1a56db;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold">Online Appointments</h6>
                        <p class="text-muted small mb-0">Book appointments online from anywhere, anytime.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="rounded-4 p-5 text-white text-center"
                     style="background: linear-gradient(135deg, #1a56db, #1e429f);">
                    <i class="fas fa-hospital-alt fa-5x mb-3 opacity-75"></i>
                    <h4 class="fw-bold">Book Your Appointment Today</h4>
                    <p class="text-white-50">Join 50,000+ patients who trust MediCare</p>
                    <a href="{{ route('register') }}"
                       class="btn btn-light text-primary fw-bold px-4">
                        Get Started Free
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection