@extends('layouts.app')

@section('title', 'IDReady - Kenya National ID Status Checker')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-orb-cyan"></div>
        <div class="hero-orb-purple"></div>
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0 reveal-left">
                    <div class="d-flex align-items-center gap-2 flex-wrap justify-content-center justify-content-lg-start mb-3">
                        <div class="hero-badge"><i class="bi bi-shield-check"></i>Official Service</div>
                        <div class="verified-inline">
                            <span class="verified-ring"></span>
                            Verified System
                        </div>
                    </div>
                    <h1 class="hero-title">Check Your National ID Status</h1>
                    <p class="hero-text">Find out if your Kenyan National ID card is ready for collection. No need to visit a chief's office or registration center.</p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                        <a href="{{ route('status') }}" class="btn btn-cyan btn-lg">
                            <i class="bi bi-fingerprint me-2"></i>Check Your Status
                        </a>
                        <a href="{{ route('about') }}" class="btn btn-ghost btn-lg">
                            <i class="bi bi-info-circle"></i>Learn More
                        </a>
                    </div>
                    <div class="hero-stats mt-4">
                        <div class="stat-item">
                            <span class="stat-number" id="statRecords">0</span>
                            <span class="stat-label">Records</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" id="statReady">0</span>
                            <span class="stat-label">Ready Today</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" id="statCenters">290+</span>
                            <span class="stat-label">Centers</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 reveal-right">
                    <div class="position-relative">
                        <!-- Neon Map Interface -->
                        <div class="neon-map mb-3" style="min-height:280px;">
                            <div class="neon-map-corner neon-map-corner-tl"></div>
                            <div class="neon-map-corner neon-map-corner-tr"></div>
                            <div class="neon-map-corner neon-map-corner-bl"></div>
                            <div class="neon-map-corner neon-map-corner-br"></div>
                            <div class="neon-map-header">
                                <div class="neon-map-title">
                                    <span class="status-dot live"></span>
                                    New Aether City
                                </div>
                                <div class="neon-map-coords">
                                    <span class="mono">1.2921° S · 36.8219° E</span>
                                </div>
                            </div>
                            <div class="neon-map-terrain" id="neonMapTerrain">
                                <div class="neon-map-road neon-map-road-h" style="top:33%;"></div>
                                <div class="neon-map-road neon-map-road-h" style="top:66%;"></div>
                                <div class="neon-map-road neon-map-road-v" style="left:25%;"></div>
                                <div class="neon-map-road neon-map-road-v" style="left:50%;"></div>
                                <div class="neon-map-road neon-map-road-v" style="left:75%;"></div>
                                <div class="neon-map-block" style="top:10%;left:28%;width:18%;height:15%;"></div>
                                <div class="neon-map-block" style="top:10%;left:55%;width:12%;height:20%;"></div>
                                <div class="neon-map-block" style="top:40%;left:8%;width:14%;height:12%;"></div>
                                <div class="neon-map-block" style="top:40%;left:55%;width:20%;height:18%;"></div>
                                <div class="neon-map-block" style="top:42%;left:78%;width:10%;height:25%;"></div>
                                <div class="neon-map-block" style="top:72%;left:30%;width:15%;height:12%;"></div>
                            </div>
                            <!-- Connection lines -->
                            <div class="neon-connection" style="top:38%;left:18%;width:20%;transform:rotate(15deg);"></div>
                            <div class="neon-connection" style="top:42%;left:35%;width:25%;transform:rotate(-8deg);"></div>
                            <div class="neon-connection" style="top:55%;left:20%;width:30%;transform:rotate(25deg);"></div>
                            <div class="neon-connection" style="top:60%;left:40%;width:15%;transform:rotate(-20deg);"></div>
                            <!-- Data particles -->
                            <div class="neon-data-particle" style="top:38%;left:18%;animation-delay:0s;"></div>
                            <div class="neon-data-particle" style="top:42%;left:35%;animation-delay:0.8s;"></div>
                            <div class="neon-data-particle" style="top:55%;left:20%;animation-delay:1.6s;"></div>
                            <div class="neon-data-particle" style="top:60%;left:40%;animation-delay:2.4s;"></div>
                            <!-- Nodes -->
                            <div class="neon-node" style="top:35%;left:20%;">
                                <div class="neon-node-dot"></div>
                                <div class="neon-node-label">Nairobi GPO</div>
                            </div>
                            <div class="neon-node neon-node-tower" style="top:28%;left:38%;">
                                <div class="neon-node-dot"></div>
                                <div class="neon-node-label">Data Tower &alpha;</div>
                            </div>
                            <div class="neon-node" style="top:52%;left:43%;">
                                <div class="neon-node-dot"></div>
                                <div class="neon-node-label">Mombasa Hub</div>
                            </div>
                            <div class="neon-node neon-node-tower" style="top:48%;left:22%;">
                                <div class="neon-node-dot"></div>
                                <div class="neon-node-label">Data Tower &beta;</div>
                            </div>
                            <div class="neon-node" style="top:68%;left:33%;">
                                <div class="neon-node-dot"></div>
                                <div class="neon-node-label">Kisumu Center</div>
                            </div>
                            <div class="neon-node neon-node-tower" style="top:60%;left:53%;">
                                <div class="neon-node-dot"></div>
                                <div class="neon-node-label">Data Tower &gamma;</div>
                            </div>
                            <!-- Legend -->
                            <div class="neon-map-legend">
                                <div class="neon-map-legend-item">
                                    <span class="neon-map-legend-dot" style="background:var(--cyan);box-shadow:0 0 6px var(--cyan-glow);"></span>
                                    Collection Center
                                </div>
                                <div class="neon-map-legend-item">
                                    <span class="neon-map-legend-dot" style="background:var(--teal);box-shadow:0 0 6px var(--teal-glow);"></span>
                                    Data Tower
                                </div>
                            </div>
                        </div>
                        <!-- QR glass overlay -->
                        <div class="qr-glass position-absolute" style="bottom:10px;right:10px;z-index:10;">
                            <div class="qr-glass-icon">
                                <i class="bi bi-qr-code"></i>
                            </div>
                            <div class="qr-glass-text">
                                <p>Scan & Verify</p>
                                <small><span class="mono">IDReady</span> Secure</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- System Health — Telemetry Section -->
    <section class="section section-light">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5 reveal-left">
                    <div class="telemetry-panel h-100">
                        <div class="telemetry-header">
                            <div class="telemetry-title">
                                <i class="bi bi-activity"></i>
                                System Health
                            </div>
                            <span class="telemetry-timestamp">
                                <span class="status-dot live" style="width:5px;height:5px;vertical-align:middle;margin-right:4px;"></span>
                                LIVE
                            </span>
                        </div>
                        <div class="telemetry-metric">
                            <div class="telemetry-metric-icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div class="telemetry-metric-info">
                                <div class="telemetry-metric-label">Verification Success Rate</div>
                                <div class="telemetry-metric-value">
                                    99.98<span class="telemetry-metric-unit">%</span>
                                </div>
                            </div>
                            <div class="sparkline" id="sparklineSuccess">
                                <div class="sparkline-bar" style="height:80%;"></div>
                                <div class="sparkline-bar" style="height:65%;"></div>
                                <div class="sparkline-bar" style="height:90%;"></div>
                                <div class="sparkline-bar" style="height:85%;"></div>
                                <div class="sparkline-bar" style="height:95%;"></div>
                                <div class="sparkline-bar" style="height:88%;"></div>
                                <div class="sparkline-bar" style="height:98%;"></div>
                                <div class="sparkline-bar" style="height:92%;"></div>
                                <div class="sparkline-bar" style="height:100%;"></div>
                                <div class="sparkline-bar" style="height:99%;"></div>
                            </div>
                        </div>
                        <div class="telemetry-metric">
                            <div class="telemetry-metric-icon">
                                <i class="bi bi-speedometer2"></i>
                            </div>
                            <div class="telemetry-metric-info">
                                <div class="telemetry-metric-label">Network Latency</div>
                                <div class="telemetry-metric-value">
                                    12<span class="telemetry-metric-unit">ms</span>
                                </div>
                            </div>
                            <div class="sparkline" id="sparklineLatency" style="width:80px;">
                                <div class="sparkline-bar" style="height:30%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:45%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:25%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:50%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:35%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:20%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:40%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:28%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:32%;background:var(--teal);"></div>
                                <div class="sparkline-bar" style="height:18%;background:var(--teal);"></div>
                            </div>
                        </div>
                        <div class="telemetry-metric">
                            <div class="telemetry-metric-icon">
                                <i class="bi bi-database"></i>
                            </div>
                            <div class="telemetry-metric-info">
                                <div class="telemetry-metric-label">Active Connections</div>
                                <div class="telemetry-metric-value">
                                    1,847<span class="telemetry-metric-unit">nodes</span>
                                </div>
                            </div>
                            <div class="waveform waveform-lg">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </div>
                        </div>
                        <div class="telemetry-metric">
                            <div class="telemetry-metric-icon">
                                <i class="bi bi-cpu"></i>
                            </div>
                            <div class="telemetry-metric-info">
                                <div class="telemetry-metric-label">System Uptime</div>
                                <div class="telemetry-metric-value">
                                    99.997<span class="telemetry-metric-unit">%</span>
                                </div>
                            </div>
                            <div class="success-rate">
                                <i class="bi bi-shield-check"></i>
                                <span class="success-rate-value">SLA 3</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 reveal-right">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="tech-image h-100">
                                <div class="img-placeholder">
                                    <div class="img-placeholder-content">
                                        <i class="bi bi-qr-code-scan"></i>
                                        <span>Scan Verification in Field</span>
                                    </div>
                                </div>
                                <div class="tech-image-overlay"></div>
                                <div class="tech-image-glass">
                                    <p><strong>Field Verification</strong> &mdash; NFC-enabled ID scanning at collection points &middot; <span class="mono">12ms</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="tech-image h-100">
                                <div class="img-placeholder">
                                    <div class="img-placeholder-content">
                                        <i class="bi bi-fingerprint"></i>
                                        <span>Biometric Authentication</span>
                                    </div>
                                </div>
                                <div class="tech-image-overlay"></div>
                                <div class="tech-image-glass">
                                    <p><strong>Biometric Auth</strong> &mdash; Fingerprint and facial matching &middot; <span class="mono">99.98%</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="tech-image">
                                <div class="img-placeholder" style="aspect-ratio:21/6;">
                                    <div class="img-placeholder-content">
                                        <i class="bi bi-shield-check"></i>
                                        <span>Secure Document Processing Pipeline</span>
                                    </div>
                                </div>
                                <div class="tech-image-overlay"></div>
                                <div class="tech-image-glass">
                                    <p>
                                        <strong>Processing Pipeline</strong> &mdash;
                                        End-to-end encrypted document verification with real-time status propagation
                                        <span class="ms-2 verified-inline" style="font-size:0.55rem;">
                                            <span class="verified-ring"></span> Secured
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section section-dark">
        <div class="container">
            <div class="reveal">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                    <div class="verified-badge verified-badge-sm">
                        <div class="verified-badge-inner">
                            <i class="bi bi-check-lg"></i>
                        </div>
                    </div>
                </div>
                <h2 class="section-title text-center">How It Works</h2>
                <p class="section-subtitle text-center">Check your ID status in three simple steps</p>
            </div>
            <div class="row g-4 mt-3 stagger-children">
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <div class="step-number">1</div>
                        <i class="bi bi-keyboard fs-1 text-primary mb-3"></i>
                        <h5>Enter Your ID Number</h5>
                        <p>Type in your National ID application number on the status check page.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <div class="step-number">2</div>
                        <i class="bi bi-cloud-arrow-up fs-1 text-primary mb-3"></i>
                        <h5>Submit Request</h5>
                        <p>Your request is securely processed against our database in real-time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card text-center">
                        <div class="step-number">3</div>
                        <i class="bi bi-envelope-paper fs-1 text-primary mb-3"></i>
                        <h5>Get Your Status</h5>
                        <p>Receive instant feedback on whether your ID is ready for collection.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Network Coverage — Neon Map Full Section -->
    <section class="section section-light">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 reveal-left">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="status-dot live"></span>
                        <span class="mono" style="font-size:0.7rem;color:var(--text-muted);letter-spacing:1px;text-transform:uppercase;">Network Coverage · Live</span>
                    </div>
                    <h2 class="section-title">National Coverage Network</h2>
                    <p class="section-subtitle" style="max-width:100%;">Our real-time geospatial monitoring grid spans 290+ collection centers with redundant data towers ensuring millisecond-level status propagation.</p>
                    <div class="d-flex flex-wrap gap-3 mt-3">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="neon-map-legend-dot" style="width:8px;height:8px;background:var(--cyan);box-shadow:0 0 8px var(--cyan-glow);border-radius:50%;display:inline-block;"></span>
                                <span class="mono" style="font-size:0.75rem;color:var(--text-secondary);">290 Centers</span>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="neon-map-legend-dot" style="width:8px;height:8px;background:var(--teal);box-shadow:0 0 8px var(--teal-glow);border-radius:50%;display:inline-block;"></span>
                                <span class="mono" style="font-size:0.75rem;color:var(--text-secondary);">47 Counties</span>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="neon-map-legend-dot" style="width:8px;height:8px;background:var(--purple);box-shadow:0 0 8px var(--purple-glow);border-radius:50%;display:inline-block;"></span>
                                <span class="mono" style="font-size:0.75rem;color:var(--text-secondary);">12ms Avg Latency</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 reveal-right">
                    <div class="neon-map" style="min-height:300px;">
                        <div class="neon-map-corner neon-map-corner-tl"></div>
                        <div class="neon-map-corner neon-map-corner-tr"></div>
                        <div class="neon-map-corner neon-map-corner-bl"></div>
                        <div class="neon-map-corner neon-map-corner-br"></div>
                        <div class="neon-map-header">
                            <div class="neon-map-title">
                                <span class="status-dot live"></span>
                                Kenya Region · 47 Counties
                            </div>
                            <div class="neon-map-coords">
                                <span class="mono">SYNC · 847 nodes</span>
                            </div>
                        </div>
                        <div class="neon-map-terrain">
                            <div class="neon-map-road neon-map-road-h" style="top:25%;"></div>
                            <div class="neon-map-road neon-map-road-h" style="top:50%;"></div>
                            <div class="neon-map-road neon-map-road-h" style="top:75%;"></div>
                            <div class="neon-map-road neon-map-road-v" style="left:20%;"></div>
                            <div class="neon-map-road neon-map-road-v" style="left:40%;"></div>
                            <div class="neon-map-road neon-map-road-v" style="left:60%;"></div>
                            <div class="neon-map-road neon-map-road-v" style="left:80%;"></div>
                            <div class="neon-map-block" style="top:8%;left:22%;width:14%;height:12%;"></div>
                            <div class="neon-map-block" style="top:8%;left:62%;width:16%;height:14%;"></div>
                            <div class="neon-map-block" style="top:33%;left:42%;width:12%;height:10%;"></div>
                            <div class="neon-map-block" style="top:55%;left:12%;width:10%;height:15%;"></div>
                            <div class="neon-map-block" style="top:55%;left:65%;width:14%;height:12%;"></div>
                            <div class="neon-map-block" style="top:80%;left:35%;width:18%;height:10%;"></div>
                        </div>
                        <div class="neon-connection" style="top:30%;left:10%;width:25%;transform:rotate(10deg);"></div>
                        <div class="neon-connection" style="top:25%;left:30%;width:30%;transform:rotate(-5deg);"></div>
                        <div class="neon-connection" style="top:45%;left:15%;width:35%;transform:rotate(20deg);"></div>
                        <div class="neon-connection" style="top:50%;left:45%;width:20%;transform:rotate(-15deg);"></div>
                        <div class="neon-connection" style="top:70%;left:25%;width:28%;transform:rotate(8deg);"></div>
                        <div class="neon-data-particle" style="top:30%;left:10%;animation-delay:0.2s;"></div>
                        <div class="neon-data-particle" style="top:25%;left:30%;animation-delay:1.0s;"></div>
                        <div class="neon-data-particle" style="top:45%;left:15%;animation-delay:1.8s;"></div>
                        <div class="neon-data-particle" style="top:50%;left:45%;animation-delay:0.6s;"></div>
                        <div class="neon-data-particle" style="top:70%;left:25%;animation-delay:2.2s;"></div>
                        <div class="neon-node" style="top:22%;left:15%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Nairobi</div>
                        </div>
                        <div class="neon-node neon-node-tower" style="top:18%;left:35%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Tower &kappa;</div>
                        </div>
                        <div class="neon-node" style="top:38%;left:40%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Mombasa</div>
                        </div>
                        <div class="neon-node" style="top:42%;left:18%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Machakos</div>
                        </div>
                        <div class="neon-node" style="top:65%;left:35%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Kisumu</div>
                        </div>
                        <div class="neon-node neon-node-tower" style="top:55%;left:55%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Tower &lambda;</div>
                        </div>
                        <div class="neon-node" style="top:75%;left:28%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Eldoret</div>
                        </div>
                        <div class="neon-node" style="top:30%;left:65%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Garissa</div>
                        </div>
                        <div class="neon-node neon-node-tower" style="top:82%;left:55%;">
                            <div class="neon-node-dot"></div>
                            <div class="neon-node-label">Tower &mu;</div>
                        </div>
                        <div class="neon-map-legend">
                            <div class="neon-map-legend-item">
                                <span class="neon-map-legend-dot" style="background:var(--cyan);box-shadow:0 0 6px var(--cyan-glow);"></span>
                                Center
                            </div>
                            <div class="neon-map-legend-item">
                                <span class="neon-map-legend-dot" style="background:var(--teal);box-shadow:0 0 6px var(--teal-glow);"></span>
                                Tower
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Global Activity — Security Nodes -->
    <section class="section section-dark">
        <div class="container">
            <div class="reveal text-center mb-4">
                <h2 class="section-title">Global Node Activity</h2>
                <p class="section-subtitle">Real-time data traffic visualization across jurisdictions with encrypted interconnect</p>
            </div>
            <div class="global-nodes reveal-scale">
                <div class="global-nodes-grid"></div>
                <div class="global-nodes-glass"></div>
                <div class="global-nodes-header">
                    <div class="global-nodes-title">
                        <span class="status-dot live"></span>
                        Global Node Activity
                    </div>
                    <div class="global-nodes-status">
                        <span class="mono">ENC: AES-256</span>
                        <span class="status-dot live" style="width:5px;height:5px;"></span>
                    </div>
                </div>
                <!-- Orbital arcs -->
                <div class="global-arc global-arc-1"></div>
                <div class="global-arc global-arc-2"></div>
                <div class="global-arc global-arc-3"></div>
                <!-- Interconnection links -->
                <div class="global-link" style="top:28%;left:15%;width:20%;transform:rotate(12deg);"></div>
                <div class="global-link" style="top:32%;left:30%;width:25%;transform:rotate(-8deg);"></div>
                <div class="global-link" style="top:45%;left:10%;width:30%;transform:rotate(18deg);"></div>
                <div class="global-link" style="top:40%;left:35%;width:20%;transform:rotate(-12deg);"></div>
                <div class="global-link" style="top:55%;left:20%;width:35%;transform:rotate(5deg);"></div>
                <div class="global-link" style="top:50%;left:50%;width:20%;transform:rotate(-20deg);"></div>
                <div class="global-link" style="top:65%;left:15%;width:25%;transform:rotate(15deg);"></div>
                <div class="global-link" style="top:70%;left:35%;width:30%;transform:rotate(-5deg);"></div>
                <!-- Traffic particles -->
                <div class="global-traffic" style="top:28%;left:15%;animation-delay:0s;"></div>
                <div class="global-traffic" style="top:32%;left:30%;animation-delay:1.2s;"></div>
                <div class="global-traffic" style="top:45%;left:10%;animation-delay:0.6s;"></div>
                <div class="global-traffic" style="top:40%;left:35%;animation-delay:1.8s;"></div>
                <div class="global-traffic" style="top:55%;left:20%;animation-delay:0.3s;"></div>
                <div class="global-traffic" style="top:50%;left:50%;animation-delay:2.1s;"></div>
                <div class="global-traffic" style="top:65%;left:15%;animation-delay:1.5s;"></div>
                <div class="global-traffic" style="top:70%;left:35%;animation-delay:0.9s;"></div>
                <!-- Nodes -->
                <div class="global-node" style="top:35%;left:18%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below" style="color:var(--cyan);">NBO-01</div>
                </div>
                <div class="global-node global-node-cluster" style="top:28%;left:35%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below" style="color:var(--teal);">CLUSTER-&alpha;</div>
                </div>
                <div class="global-node global-node-gateway" style="top:48%;left:13%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below" style="color:var(--purple);">GW-KSM</div>
                </div>
                <div class="global-node" style="top:42%;left:38%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below">MBA-02</div>
                </div>
                <div class="global-node global-node-cluster" style="top:58%;left:22%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below" style="color:var(--teal);">CLUSTER-&beta;</div>
                </div>
                <div class="global-node" style="top:52%;left:52%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below">NKR-03</div>
                </div>
                <div class="global-node global-node-gateway" style="top:68%;left:18%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below" style="color:var(--purple);">GW-ELD</div>
                </div>
                <div class="global-node" style="top:72%;left:38%;">
                    <div class="global-node-dot"></div>
                    <div class="global-node-label global-node-label-below">KSM-04</div>
                </div>
                <!-- Cluster badges -->
                <div class="global-cluster-badge" style="bottom:20%;right:15%;">EAC Region · 847 nodes synced</div>
                <div class="global-cluster-badge" style="top:12%;left:12%;">ENC: AES-256 · <span class="mono">SLA 3</span></div>
            </div>
            <div class="row g-3 mt-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="verified-badge verified-badge-sm" style="width:36px;height:36px;">
                            <div class="verified-badge-inner" style="width:26px;height:26px;">
                                <i class="bi bi-shield-check" style="font-size:0.7rem;"></i>
                            </div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;font-weight:700;color:var(--text-primary);">End-to-End Encrypted</div>
                            <small style="font-size:0.6rem;color:var(--text-muted);">AES-256 · Perfect Forward Secrecy</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="verified-badge verified-badge-sm" style="width:36px;height:36px;">
                            <div class="verified-badge-inner" style="width:26px;height:26px;">
                                <i class="bi bi-diagram-3" style="font-size:0.7rem;"></i>
                            </div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;font-weight:700;color:var(--text-primary);">Distributed Nodes</div>
                            <small style="font-size:0.6rem;color:var(--text-muted);">47 counties · 3 data clusters</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="verified-badge verified-badge-sm" style="width:36px;height:36px;">
                            <div class="verified-badge-inner" style="width:26px;height:26px;">
                                <i class="bi bi-graph-up-arrow" style="font-size:0.7rem;"></i>
                            </div>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;font-weight:700;color:var(--text-primary);">Real-Time Sync</div>
                            <small style="font-size:0.6rem;color:var(--text-muted);">Millisecond propagation · 99.997% uptime</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="section section-light">
        <div class="container">
            <div class="reveal">
                <h2 class="section-title text-center">Why Use IDReady?</h2>
                <p class="section-subtitle text-center">A modern approach to public service</p>
            </div>
            <div class="row g-4 mt-3 stagger-children">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-clock fs-2 text-primary"></i>
                        <h5>Save Time</h5>
                        <p>No queues, no travel. Check from anywhere using your phone.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-shield-lock fs-2 text-primary"></i>
                        <h5>Secure & Private</h5>
                        <p>Your data is encrypted and handled with strict security protocols.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-phone fs-2 text-primary"></i>
                        <h5>Mobile First</h5>
                        <p>Optimized for smartphones and works on slow internet connections.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-wifi-off fs-2 text-primary"></i>
                        <h5>Works Offline</h5>
                        <p>Core pages available even without internet when installed as an app.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-arrow-repeat fs-2 text-primary"></i>
                        <h5>Real-Time Updates</h5>
                        <p>Status information updated as soon as records are processed.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-hand-thumbs-up fs-2 text-primary"></i>
                        <h5>Trusted Service</h5>
                        <p>Built in partnership with government registration services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Check -->
    <section class="section section-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center reveal">
                    <h2 class="section-title">Ready to Check?</h2>
                    <p class="section-subtitle">Enter your National ID number below to check immediately.</p>
                    <div class="quick-check-form mt-4">
                        <form id="quickCheckForm" class="row g-2 justify-content-center" action="{{ route('home') }}" method="GET">
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-lg" id="quickIdInput" placeholder="e.g. ID12345678 or 12345678" maxlength="12" required pattern="(ID)?\d{8,10}" title="Enter a valid National ID number">
                            </div>
                            <div class="col-sm-4">
                                <button type="submit" class="btn btn-cyan btn-lg w-100">
                                    <i class="bi bi-fingerprint me-2"></i>Check
                                </button>
                            </div>
                        </form>
                        <div id="quickResult" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
(function() {
    const recordsEl = document.getElementById('statRecords');
    const readyEl = document.getElementById('statReady');
    if (!recordsEl || !readyEl) return;
    const targetRecords = 128474;
    const targetReady = 9841;
    const duration = 2000;
    const steps = 60;
    const interval = duration / steps;
    let current = 0;
    function animate() {
        if (current >= steps) {
            recordsEl.textContent = targetRecords.toLocaleString();
            readyEl.textContent = targetReady.toLocaleString();
            return;
        }
        current++;
        const ease = 1 - Math.pow(1 - current / steps, 3);
        recordsEl.textContent = Math.round(targetRecords * ease).toLocaleString();
        readyEl.textContent = Math.round(targetReady * ease).toLocaleString();
        requestAnimationFrame(() => setTimeout(animate, interval));
    }
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            animate();
            observer.disconnect();
        }
    }, { threshold: 0.3 });
    observer.observe(recordsEl.closest('.hero-stats'));
})();
</script>
@endpush
