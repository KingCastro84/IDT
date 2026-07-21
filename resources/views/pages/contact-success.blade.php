@extends('layouts.app')

@section('title', 'Message Sent - IDReady')

@section('content')
    <section class="page-hero">
        <div class="container text-center">
            <h1 class="page-hero-title">Message Sent</h1>
            <p class="page-hero-text">Thank you for reaching out to us</p>
        </div>
    </section>

    <section class="section section-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center reveal">
                    <div class="content-card">
                        <div class="mb-4">
                            <div class="verified-badge" style="width:80px;height:80px;margin:0 auto;">
                                <div class="verified-badge-inner" style="width:60px;height:60px;">
                                    <i class="bi bi-check-lg" style="font-size:1.5rem;"></i>
                                </div>
                            </div>
                        </div>
                        <h3>Thank You!</h3>
                        <p class="text-muted mt-3">Your message has been received. Our support team will get back to you within 24 hours.</p>
                        <div class="mt-4">
                            <a href="{{ route('home') }}" class="btn btn-cyan">
                                <i class="bi bi-house me-2"></i>Return Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
