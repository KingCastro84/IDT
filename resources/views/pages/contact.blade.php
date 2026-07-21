@extends('layouts.app')

@section('title', 'Contact - IDReady')

@section('content')
    <section class="page-hero">
        <div class="container text-center">
            <h1 class="page-hero-title">Contact Us</h1>
            <p class="page-hero-text">We are here to help. Reach out to our support team.</p>
        </div>
    </section>

    <section class="section section-light">
        <div class="container">
            <div class="row g-4 stagger-children">
                <div class="col-lg-5">
                    <div class="content-card h-100">
                        <h3>Get In Touch</h3>
                        <p>Having trouble with your ID status check? Contact us through any of the channels below.</p>
                        <ul class="contact-list">
                            <li><i class="bi bi-envelope-fill text-primary me-3"></i> support@idready.go.ke</li>
                            <li><i class="bi bi-telephone-fill text-primary me-3"></i> +254 20 123 4567</li>
                            <li><i class="bi bi-geo-alt-fill text-primary me-3"></i> Harambee Avenue, Nairobi, Kenya</li>
                            <li><i class="bi bi-clock-fill text-primary me-3"></i> Mon-Fri: 8:00 AM - 5:00 PM EAT</li>
                        </ul>
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle me-2"></i>
                            For urgent issues, please visit your nearest Huduma Centre.
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="content-card">
                        <h3>Send Us a Message</h3>
                        <form id="contactForm">
                            <div class="mb-3">
                                <label for="contactName" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="contactName" required maxlength="100">
                            </div>
                            <div class="mb-3">
                                <label for="contactEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="contactEmail" required>
                            </div>
                            <div class="mb-3">
                                <label for="contactSubject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="contactSubject" required maxlength="200">
                            </div>
                            <div class="mb-3">
                                <label for="contactMessage" class="form-label">Message</label>
                                <textarea class="form-control" id="contactMessage" rows="5" required maxlength="2000"></textarea>
                                <div class="form-text">Maximum 2000 characters.</div>
                            </div>
                            <button type="submit" class="btn btn-cyan w-100">
                                <i class="bi bi-send me-2"></i>Send Message
                            </button>
                        </form>
                        <div id="contactResult" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
