@extends('layouts.app')

@section('title', 'Check Status - IDReady')

@section('content')
    <section class="page-hero">
        <div class="container text-center">
            <h1 class="page-hero-title">Check Your ID Status</h1>
            <p class="page-hero-text">Enter your National ID application number to check if your ID is ready</p>
        </div>
    </section>

    <section class="section section-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 reveal-scale">
                    <div class="status-card">
                        <div class="status-card-header text-center">
                            <i class="bi bi-identification-card fs-1 text-primary"></i>
                            <h4 class="mt-2">National ID Lookup</h4>
                        </div>
                        <div class="status-card-body">
                            <form id="statusCheckForm">
                                <div class="mb-4">
                                    <label for="nationalId" class="form-label">National ID Number</label>
                                    <input type="text" class="form-control form-control-lg" id="nationalId"
                                           placeholder="e.g. ID12345678 or 12345678"
                                           maxlength="12" required
                                           pattern="(ID)?\d{8,10}"
                                           title="Enter a valid National ID number (8-10 digits, optional ID prefix)"
                                           autocomplete="off">
                                    <div class="form-text">Enter the ID number from your application receipt.</div>
                                </div>
                                <button type="submit" class="btn btn-cyan btn-lg w-100" id="checkBtn">
                                    <i class="bi bi-fingerprint me-2"></i>Check Status
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Loading Spinner -->
                    <div id="loadingSpinner" class="text-center my-4" style="display:none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Checking your ID status...</p>
                    </div>

                    <!-- Result Display -->
                    <div id="statusResult" class="mt-4" style="display:none;"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center reveal">
                    <h2 class="section-title text-white">Frequently Asked Questions</h2>
                    <div class="accordion mt-4" id="faqAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    What ID number do I need?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Enter the National ID application number found on your application receipt. It typically starts with "ID" followed by 8 digits.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    How long does ID processing take?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Standard processing takes 2-3 weeks. Some applications may take longer depending on the registration center and application volume.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Where do I collect my ID?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Collection location will be displayed in your status result. Typically it is the same registration center where you applied.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Is this service free?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">Yes, this is a free public service. You do not need to pay anything to check your ID status.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
