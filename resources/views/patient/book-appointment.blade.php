@extends('layouts.app')
@section('title', 'Book Appointment')
@section('content')

<div style="background:#f8faff; min-height:100vh;" class="py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">
                        <i class="fas fa-calendar-plus me-2" style="color:#1a56db;"></i>
                        Book an Appointment
                    </h4>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('patient.appointments.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Select Doctor</label>
                                <select name="doctor_id" class="form-select" required>
                                    <option value="">-- Choose a Doctor --</option>
                                    @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">
                                        {{ $doctor->user->name }} —
                                        {{ $doctor->specialization }} |
                                        Rs. {{ $doctor->consultation_fee }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Appointment Date</label>
                                <input type="date" name="appointment_date"
                                       class="form-control"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Appointment Time</label>
                                <input type="time" name="appointment_time"
                                       class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Type</label>
                                <select name="type" class="form-select" required>
                                    <option value="physical">Physical Visit</option>
                                    <option value="online">Online Consultation</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Symptoms / Reason</label>
                                <textarea name="symptoms" class="form-control" rows="4"
                                          placeholder="Describe your symptoms..." required></textarea>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary-custom px-4">
                                    <i class="fas fa-check me-2"></i>Book Appointment
                                </button>
                                <a href="{{ route('patient.dashboard') }}"
                                   class="btn btn-outline-secondary px-4">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection