@extends('layouts.app')
@section('title', 'Our Doctors')
@section('content')

{{-- Hero --}}
<section style="background: linear-gradient(135deg, #1a56db, #1e429f);" class="py-5 text-white">
    <div class="container text-center py-3">
        <h1 class="fw-bold display-5">Our Expert Doctors</h1>
        <p class="lead text-white-50">Meet our team of world-class specialists</p>
    </div>
</section>

{{-- Filter --}}
<section class="py-4" style="background:#f8faff;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 p-3">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" class="form-control"
                                   placeholder="🔍 Search doctor by name...">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select">
                                <option>All Specializations</option>
                                <option>Cardiology</option>
                                <option>Neurology</option>
                                <option>Orthopedics</option>
                                <option>Pediatrics</option>
                                <option>Dermatology</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn w-100 text-white btn-primary-custom">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Doctors Grid --}}
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @php
            $doctors = [
                ['name' => 'Dr. Ahmed Khan', 'spec' => 'Cardiologist', 'exp' => '15 Years', 'fee' => '2,000'],
                ['name' => 'Dr. Sara Ali', 'spec' => 'Neurologist', 'exp' => '12 Years', 'fee' => '2,500'],
                ['name' => 'Dr. Usman Malik', 'spec' => 'Orthopedic', 'exp' => '10 Years', 'fee' => '1,500'],
                ['name' => 'Dr. Ayesha Raza', 'spec' => 'Pediatrician', 'exp' => '8 Years', 'fee' => '1,200'],
                ['name' => 'Dr. Bilal Hassan', 'spec' => 'Dermatologist', 'exp' => '9 Years', 'fee' => '1,800'],
                ['name' => 'Dr. Fatima Sheikh', 'spec' => 'Gynecologist', 'exp' => '14 Years', 'fee' => '2,200'],
            ];
            @endphp
            @foreach($doctors as $doctor)
            <div class="col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden hover-card h-100">
                    <div class="text-center pt-4" style="background:#ebf5ff;">
                        <div class="rounded-circle d-inline-flex align-items-center
                                    justify-content-center mb-3"
                             style="width:90px;height:90px;background:#1a56db;">
                            <i class="fas fa-user-md fa-3x text-white"></i>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">{{ $doctor['name'] }}</h5>
                        <span class="badge mb-2 px-3 py-1"
                              style="background:#ebf5ff;color:#1a56db;">
                            {{ $doctor['spec'] }}
                        </span>
                        <div class="d-flex justify-content-around my-3 text-muted small">
                            <span><i class="fas fa-briefcase me-1"></i>{{ $doctor['exp'] }}</span>
                            <span><i class="fas fa-money-bill me-1"></i>Rs. {{ $doctor['fee'] }}</span>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                            <small class="text-muted ms-1">(4.5)</small>
                        </div>
                        <a href="{{ route('register') }}"
                           class="btn btn-primary-custom w-100 rounded-3">
                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection