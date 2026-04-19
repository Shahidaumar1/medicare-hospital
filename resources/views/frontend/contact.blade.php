@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')

{{-- Hero --}}
<section style="background: linear-gradient(135deg, #1a56db, #1e429f);" class="py-5 text-white">
    <div class="container text-center py-3">
        <h1 class="fw-bold display-5">Contact Us</h1>
        <p class="lead text-white-50">We're here to help you 24/7</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            {{-- Contact Info --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <h4 class="fw-bold mb-4">Get In Touch</h4>
                    <div class="d-flex mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width:50px;height:50px;background:#ebf5ff;">
                            <i class="fas fa-phone" style="color:#1a56db;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Phone</h6>
                            <p class="text-muted small mb-0">+92 300 1234567</p>
                            <p class="text-muted small mb-0">+92 42 1234567</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width:50px;height:50px;background:#ebf5ff;">
                            <i class="fas fa-envelope" style="color:#1a56db;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="text-muted small mb-0">info@medicare.pk</p>
                            <p class="text-muted small mb-0">support@medicare.pk</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width:50px;height:50px;background:#ebf5ff;">
                            <i class="fas fa-clock" style="color:#1a56db;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Hours</h6>
                            <p class="text-muted small mb-0">Mon - Sat: 8am - 10pm</p>
                            <p class="text-muted small mb-0">Emergency: 24/7</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width:50px;height:50px;background:#ebf5ff;">
                            <i class="fas fa-map-marker-alt" style="color:#1a56db;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Main Branch</h6>
                            <p class="text-muted small mb-0">Main Boulevard, Gulberg III</p>
                            <p class="text-muted small mb-0">Lahore, Pakistan</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h4 class="fw-bold mb-4">Send Us a Message</h4>
                    <form>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name</label>
                                <input type="text" class="form-control" placeholder="Ahmed Ali">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" placeholder="your@email.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="text" class="form-control" placeholder="+92 300 1234567">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Subject</label>
                                <select class="form-select">
                                    <option>General Inquiry</option>
                                    <option>Appointment</option>
                                    <option>Emergency</option>
                                    <option>Feedback</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Message</label>
                                <textarea class="form-control" rows="5"
                                          placeholder="Write your message here..."></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-custom px-5 py-2">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection