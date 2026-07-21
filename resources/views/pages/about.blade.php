@extends('layouts.app')

@section('title', 'About - IDReady')

@section('content')
    <section class="page-hero">
        <div class="container text-center">
            <h1 class="page-hero-title">About IDReady</h1>
            <p class="page-hero-text">Modernizing access to National ID information</p>
        </div>
    </section>

    <section class="section section-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 reveal">
                    <div class="content-card">
                        <h2>Our Mission</h2>
                        <p>IDReady is a digital government service designed to simplify how Kenyan citizens track the status of their National ID applications. Our mission is to eliminate unnecessary travel, reduce wait times at registration centers, and provide transparent, real-time updates to citizens.</p>

                        <h2 class="mt-4">The Problem We Solve</h2>
                        <p>Currently, citizens must physically visit a chief's office or registration center to find out if their National ID is ready. This often involves multiple trips, lost time, and outdated information. IDReady brings this process online so you can check from anywhere, at any time.</p>

                        <h2 class="mt-4">How It Works</h2>
                        <p>Citizens simply enter their National ID application number on our platform. Our system securely queries the centralized database and returns the current status of the application. If the ID is ready, the collection location and instructions are provided.</p>

                        <h2 class="mt-4">Security & Privacy</h2>
                        <p>We take data protection seriously. All searches are encrypted, rate-limited to prevent abuse, and logged for audit purposes. No personal data is shared with third parties. The system is designed to comply with Kenya's Data Protection Act.</p>

                        <h2 class="mt-4">Future Plans</h2>
                        <p>IDReady is the first step toward a comprehensive digital government services platform. Future phases will include passport status tracking, business registration checking, and integration with other citizen services — all accessible through a single, unified portal.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container text-center reveal">
            <h2 class="section-title text-white">Part of the e-Government Initiative</h2>
            <p class="text-light mb-4">Delivering efficient, accessible public services to all Kenyans through digital transformation.</p>
            <div class="row justify-content-center g-3">
                <div class="col-4 col-md-2">
                    <div class="partner-badge"><i class="bi bi-building fs-2"></i><br>Interior</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="partner-badge"><i class="bi bi-globe fs-2"></i><br>ICT</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="partner-badge"><i class="bi bi-shield fs-2"></i><br>NIIMS</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="partner-badge"><i class="bi bi-person-badge fs-2"></i><br>Huduma</div>
                </div>
                <div class="col-4 col-md-2">
                    <div class="partner-badge"><i class="bi bi-bank fs-2"></i><br>e-Government</div>
                </div>
            </div>
        </div>
    </section>
@endsection
