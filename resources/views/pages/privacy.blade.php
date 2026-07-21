@extends('layouts.app')

@section('title', 'Privacy Policy - IDReady')

@section('content')
    <section class="page-hero">
        <div class="container text-center">
            <h1 class="page-hero-title">Privacy Policy</h1>
            <p class="page-hero-text">How we handle and protect your personal information</p>
        </div>
    </section>

    <section class="section section-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 reveal">
                    <div class="content-card">
                        <p class="text-muted">Last updated: 1 July 2026</p>

                        <h3>1. Introduction</h3>
                        <p>IDReady ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our National ID status checking service.</p>

                        <h3 class="mt-4">2. Information We Collect</h3>
                        <p>We collect only the information necessary to provide our service:</p>
                        <ul>
                            <li><strong>National ID Number:</strong> The application or ID number you enter to check your status.</li>
                            <li><strong>Usage Data:</strong> Anonymous data about how you interact with our service, including timestamps and page views.</li>
                            <li><strong>IP Address:</strong> Collected for rate limiting and security purposes only. Not used for tracking.</li>
                        </ul>

                        <h3 class="mt-4">3. How We Use Your Information</h3>
                        <ul>
                            <li>To process your ID status inquiry</li>
                            <li>To improve and maintain our service</li>
                            <li>To prevent abuse and ensure security</li>
                            <li>To comply with legal obligations</li>
                        </ul>

                        <h3 class="mt-4">4. Data Protection</h3>
                        <p>We implement appropriate technical and organizational measures to protect your personal data, including:</p>
                        <ul>
                            <li>Encryption in transit (HTTPS)</li>
                            <li>Secure database storage with prepared statements</li>
                            <li>Rate limiting to prevent abuse</li>
                            <li>Regular security audits</li>
                            <li>Access controls for authorized personnel only</li>
                        </ul>

                        <h3 class="mt-4">5. Data Retention</h3>
                        <p>We retain your ID number only for the duration necessary to process your inquiry. Server logs are retained for a maximum of 90 days for security purposes.</p>

                        <h3 class="mt-4">6. Third-Party Disclosure</h3>
                        <p>We do not sell, trade, or otherwise transfer your personal information to third parties. Data is shared only with authorized government entities as required by law.</p>

                        <h3 class="mt-4">7. Your Rights</h3>
                        <p>Under Kenya's Data Protection Act, you have the right to:</p>
                        <ul>
                            <li>Access your personal data</li>
                            <li>Request correction of inaccurate data</li>
                            <li>Request deletion of your data</li>
                            <li>Object to processing of your data</li>
                            <li>Lodge a complaint with the Office of the Data Protection Commissioner</li>
                        </ul>

                        <h3 class="mt-4">8. Contact Us</h3>
                        <p>If you have questions about this Privacy Policy, please contact us at <strong>support@idready.go.ke</strong> or visit our <a href="{{ route('contact') }}">Contact page</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
