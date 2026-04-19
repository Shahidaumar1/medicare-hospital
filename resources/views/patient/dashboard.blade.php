@extends('layouts.app')
@section('title', 'Patient Dashboard')
@section('content')

<div style="background:#f8faff; min-height:100vh;" class="py-4">
<div class="container">

    {{-- Welcome Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 rounded-4 text-white"
                 style="background: linear-gradient(135deg, #1a56db, #1e429f);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-1">
                                Welcome back, {{ Auth::user()->name }}! 👋
                            </h4>
                            <p class="mb-0 text-white-50">
                                Patient ID: {{ $patient->patient_code }} |
                                {{ $patient->city }}
                            </p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('patient.appointments.book') }}"
                               class="btn btn-light text-primary fw-bold">
                                <i class="fas fa-plus me-2"></i>Book Appointment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:50px;height:50px;background:#ebf5ff;">
                        <i class="fas fa-calendar-check" style="color:#1a56db;"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $totalAppointments }}</h4>
                        <small class="text-muted">Total Appointments</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:50px;height:50px;background:#fef9c3;">
                        <i class="fas fa-clock" style="color:#d97706;"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $pendingAppointments }}</h4>
                        <small class="text-muted">Pending</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:50px;height:50px;background:#dcfce7;">
                        <i class="fas fa-check-circle" style="color:#16a34a;"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $completedAppointments }}</h4>
                        <small class="text-muted">Completed</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 hover-card">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width:50px;height:50px;background:#fee2e2;">
                        <i class="fas fa-file-invoice-dollar" style="color:#dc2626;"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Rs. {{ number_format($pendingBills) }}</h4>
                        <small class="text-muted">Pending Bills</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Recent Appointments --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Recent Appointments</h5>
                        <a href="{{ route('patient.appointments') }}"
                           class="btn btn-sm btn-outline-primary rounded-3">View All</a>
                    </div>
                    @if($recentAppointments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background:#f8faff;">
                                <tr>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAppointments as $apt)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center
                                                        justify-content-center me-2"
                                                 style="width:35px;height:35px;background:#ebf5ff;">
                                                <i class="fas fa-user-md" style="color:#1a56db;font-size:12px;"></i>
                                            </div>
                                            <span class="fw-semibold">{{ $apt->doctor->user->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($apt->appointment_date)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ ucfirst($apt->type) }}</span>
                                    </td>
                                    <td>
                                        @if($apt->status == 'pending')
                                            <span class="badge" style="background:#fef9c3;color:#d97706;">Pending</span>
                                        @elseif($apt->status == 'completed')
                                            <span class="badge" style="background:#dcfce7;color:#16a34a;">Completed</span>
                                        @elseif($apt->status == 'confirmed')
                                            <span class="badge" style="background:#ebf5ff;color:#1a56db;">Confirmed</span>
                                        @else
                                            <span class="badge" style="background:#fee2e2;color:#dc2626;">Cancelled</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No appointments yet</p>
                        <a href="{{ route('patient.appointments.book') }}"
                           class="btn btn-primary-custom px-4">
                            Book Your First Appointment
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Quick Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('patient.appointments.book') }}"
                           class="btn btn-primary-custom text-start px-3">
                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                        </a>
                        <a href="{{ route('patient.appointments') }}"
                           class="btn btn-outline-primary text-start px-3">
                            <i class="fas fa-calendar-alt me-2"></i>My Appointments
                        </a>
                        <a href="{{ route('patient.records') }}"
                           class="btn btn-outline-primary text-start px-3">
                            <i class="fas fa-file-medical me-2"></i>Medical Records
                        </a>
                        <a href="{{ route('patient.bills') }}"
                           class="btn btn-outline-primary text-start px-3">
                            <i class="fas fa-file-invoice me-2"></i>My Bills
                        </a>
                        <a href="{{ route('patient.profile') }}"
                           class="btn btn-outline-primary text-start px-3">
                            <i class="fas fa-user-edit me-2"></i>Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            {{-- Patient Info Card --}}
            <div class="card border-0 shadow-sm rounded-4 mt-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">My Info</h5>
                    <div class="mb-2">
                        <small class="text-muted">Blood Group</small>
                        <p class="fw-bold mb-0 text-danger">{{ $patient->blood_group ?? 'Not set' }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">Gender</small>
                        <p class="fw-semibold mb-0">{{ ucfirst($patient->gender ?? 'Not set') }}</p>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted">City</small>
                        <p class="fw-semibold mb-0">{{ $patient->city ?? 'Not set' }}</p>
                    </div>
                    <div>
                        <small class="text-muted">Emergency Contact</small>
                        <p class="fw-semibold mb-0">{{ $patient->emergency_contact ?? 'Not set' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
</div>
@endsection