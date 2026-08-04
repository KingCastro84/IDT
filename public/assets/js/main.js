/**
 * IDReady (ID Tracker) - Main Frontend JavaScript
 * Handles status checks, contact form, PWA install, animations, and UI motion
 */

(function () {
    'use strict';

    // ============================================================
    // DOM Ready
    // ============================================================
    document.addEventListener('DOMContentLoaded', function () {

        // --- Load stats on homepage with counter animation ---
        if (document.getElementById('statRecords')) {
            loadHomeStats();
        }

        // --- Init scroll animations ---
        initRevealAnimations();

        // --- Init hero particles ---
        initHeroParticles();

        // --- Init header scroll effect ---
        initHeaderScroll();

        // --- Init scroll-to-top ---
        initScrollToTop();

        // --- Init smooth nav links ---
        initSmoothNav();

        // --- Init animated counters ---
        initCounters();

        // --- Status check form ---
        const statusForm = document.getElementById('statusCheckForm');
        if (statusForm) {
            statusForm.addEventListener('submit', handleStatusCheck);
        }

        // --- Quick check form (homepage) ---
        const quickForm = document.getElementById('quickCheckForm');
        if (quickForm) {
            quickForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const input = document.getElementById('quickIdInput');
                if (input && input.value.trim()) {
                    showPageTransition(function () {
                        window.location.href = '/status?id=' + encodeURIComponent(input.value.trim());
                    });
                }
            });
        }

        // --- Contact form ---
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', handleContactSubmit);
        }

        // --- Auto-fill status page from URL param ---
        const urlParams = new URLSearchParams(window.location.search);
        const idParam = urlParams.get('id');
        if (idParam && document.getElementById('nationalId')) {
            document.getElementById('nationalId').value = idParam;
            setTimeout(function () {
                if (document.getElementById('statusCheckForm')) {
                    document.getElementById('statusCheckForm').dispatchEvent(new Event('submit'));
                }
            }, 300);
        }

        // --- PWA Install Prompt ---
        setupInstallPrompt();

        // --- Animate step numbers on scroll ---
        animateStepNumbers();

        // --- Init neon map interactivity ---
        initNeonMap();

        // --- Init sparkline animations ---
        initSparklines();

        // --- Init global nodes visualization ---
        initGlobalNodes();

        // --- Init telemetry live clock ---
        initTelemetryClock();

        // --- NEW: Loading screen ---
        initLoadingScreen();

        // --- NEW: Top progress bar ---
        initTopProgress();

        // --- NEW: Search bar animations ---
        initSearchAnimations();

        // --- NEW: Cursor glow & trail ---
        initCursorEffects();

        // --- NEW: Parallax scrolling ---
        initParallax();

        // --- NEW: Magnetic hover buttons ---
        initMagneticButtons();

        // --- NEW: Ambient floating particles ---
        initAmbientParticles();

        // --- NEW: Tilt cards ---
        initTiltCards();

        // --- NEW: Attraction fields ---
        initAttractionFields();

        // --- NEW: Orbital systems ---
        initOrbitalSystems();

        // --- NEW: Gradient text animation ---
        initGradientText();

        // --- NEW: Glitch text hover ---
        initGlitchText();

        // --- NEW: Ripple burst on click ---
        initRippleBurst();

        // --- NEW: Navigation slideshow ---
        initNavSlideshow();
    });

    // ============================================================
    // Scroll-Triggered Reveal Animations (Intersection Observer)
    // ============================================================
    function initRevealAnimations() {
        var revealElements = document.querySelectorAll(
            '.reveal, .reveal-left, .reveal-right, .reveal-scale, .stagger-children'
        );

        if (!('IntersectionObserver' in window)) {
            revealElements.forEach(function (el) {
                el.classList.add('visible');
                if (el.classList.contains('stagger-children')) {
                    el.classList.add('revealed');
                }
            });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    if (entry.target.classList.contains('stagger-children')) {
                        entry.target.classList.add('revealed');
                    } else {
                        entry.target.classList.add('visible');
                    }
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        revealElements.forEach(function (el) {
            observer.observe(el);
        });
    }

    // ============================================================
    // Hero Particles
    // ============================================================
    function initHeroParticles() {
        var hero = document.querySelector('.hero');
        if (!hero) return;

        var particlesContainer = document.createElement('div');
        particlesContainer.className = 'hero-particles';
        hero.appendChild(particlesContainer);

        for (var i = 0; i < 12; i++) {
            var particle = document.createElement('div');
            particle.className = 'hero-particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 4 + 's';
            particle.style.animationDuration = (6 + Math.random() * 4) + 's';
            particle.style.width = (3 + Math.random() * 4) + 'px';
            particle.style.height = particle.style.width;
            particlesContainer.appendChild(particle);
        }
    }

    // ============================================================
    // Header Scroll Effect
    // ============================================================
    function initHeaderScroll() {
        var header = document.querySelector('.header');
        if (!header) return;

        var ticking = false;

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(function () {
                    if (window.scrollY > 50) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    // ============================================================
    // Scroll to Top Button
    // ============================================================
    function initScrollToTop() {
        var btn = document.querySelector('.scroll-top');
        if (!btn) return;

        window.addEventListener('scroll', function () {
            if (window.scrollY > 400) {
                btn.style.display = 'flex';
                btn.style.opacity = '1';
            } else {
                btn.style.opacity = '0';
                setTimeout(function () {
                    if (window.scrollY <= 400) {
                        btn.style.display = 'none';
                    }
                }, 300);
            }
        });

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ============================================================
    // Smooth Nav Links (with page transition)
    // ============================================================
    function initSmoothNav() {
        var navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        navLinks.forEach(function (link) {
            link.addEventListener('click', function (e) {
                // Only apply to internal links
                var href = link.getAttribute('href');
                if (href && !href.startsWith('#') && !href.startsWith('http')) {
                    e.preventDefault();
                    showPageTransition(function () {
                        window.location.href = href;
                    });
                }
            });
        });
    }

    // ============================================================
    // Page Transition Overlay
    // ============================================================
    function showPageTransition(callback) {
        var overlay = document.createElement('div');
        overlay.className = 'page-transition';
        document.body.appendChild(overlay);

        // Trigger reflow
        overlay.offsetHeight;

        overlay.classList.add('active');

        setTimeout(function () {
            if (callback) callback();
        }, 250);
    }

    // ============================================================
    // Animated Counters
    // ============================================================
    function initCounters() {
        var counters = document.querySelectorAll('.stat-number');
        counters.forEach(function (counter) {
            var targetText = counter.textContent;
            var targetNum = parseInt(targetText.replace(/\D/g, ''));
            if (isNaN(targetNum)) return;

            var suffix = targetText.replace(/[0-9]/g, '');
            var observed = false;

            var observer = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting && !observed) {
                    observed = true;
                    animateCounter(counter, targetNum, suffix);
                    observer.unobserve(counter);
                }
            }, { threshold: 0.5 });

            observer.observe(counter);
        });
    }

    function animateCounter(element, target, suffix) {
        var duration = 1500;
        var startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            var progress = Math.min((timestamp - startTime) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
            var current = Math.round(eased * target);
            element.textContent = current + suffix;
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        }

        window.requestAnimationFrame(step);
    }

    // ============================================================
    // Homepage Statistics (with counter animation)
    // ============================================================
    function loadHomeStats() {
        fetch('/api/admin/stats')
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success && data.data) {
                    var totalEl = document.getElementById('statRecords');
                    var readyEl = document.getElementById('statReady');
                    if (totalEl) totalEl.textContent = data.data.total_records || 0;
                    if (readyEl) readyEl.textContent = data.data.ready_for_collection || 0;
                    initCounters(); // re-init counters with real values
                }
            })
            .catch(function () {});
    }

    // ============================================================
    // Animate Step Numbers
    // ============================================================
    function animateStepNumbers() {
        var stepNumbers = document.querySelectorAll('.step-number');
        stepNumbers.forEach(function (num, index) {
            var targetNum = parseInt(num.textContent);
            if (isNaN(targetNum)) return;

            var observer = new IntersectionObserver(function (entries) {
                if (entries[0].isIntersecting) {
                    num.style.transform = 'scale(1.2)';
                    setTimeout(function () {
                        num.style.transform = 'scale(1)';
                    }, 200);
                    observer.unobserve(num);
                }
            }, { threshold: 0.5 });

            observer.observe(num);
        });
    }

    // ============================================================
    // Status Check Handler
    // ============================================================
    function handleStatusCheck(e) {
        e.preventDefault();

        var input = document.getElementById('nationalId');
        var resultDiv = document.getElementById('statusResult');
        var spinner = document.getElementById('loadingSpinner');
        var checkBtn = document.getElementById('checkBtn');

        var nationalId = input.value.trim();

        if (!nationalId) {
            shakeElement(input);
            showResult(resultDiv, 'Please enter your National ID number.', 'danger');
            return;
        }

        var normalized = nationalId.toUpperCase();
        var isValid = /^(ID)?\d{8,10}$/.test(normalized);
        if (!isValid) {
            shakeElement(input);
            showResult(resultDiv, 'Invalid ID number format. Enter 8-10 digits (e.g., ID12345678 or 12345678).', 'danger');
            return;
        }

        spinner.style.display = 'block';
        resultDiv.style.display = 'none';
        checkBtn.disabled = true;
        checkBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Checking...';

        var xhr = new XMLHttpRequest();
        xhr.open('POST', '/api/check-status', true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('Accept', 'application/json');

        xhr.onload = function () {
            spinner.style.display = 'none';
            checkBtn.disabled = false;
            checkBtn.innerHTML = '<i class="bi bi-fingerprint me-2"></i>Check Status';

            try {
                var response = JSON.parse(xhr.responseText);
                if (response.success && response.data) {
                    renderStatusResult(resultDiv, response.data);
                } else {
                    showResult(resultDiv, response.message || 'An error occurred. Please try again.', 'danger');
                }
            } catch (err) {
                showResult(resultDiv, 'Service temporarily unavailable. Please try again later.', 'danger');
            }
        };

        xhr.onerror = function () {
            spinner.style.display = 'none';
            checkBtn.disabled = false;
            checkBtn.innerHTML = '<i class="bi bi-fingerprint me-2"></i>Check Status';
            showResult(resultDiv, 'Network error. Please check your connection and try again.', 'danger');
        };

        xhr.send(JSON.stringify({ national_id: normalized }));
    }

    // ============================================================
    // Render Status Result
    // ============================================================
    function renderStatusResult(container, data) {
        var statusClass = data.status || 'not_found';
        var icon = '';
        var title = '';

        switch (statusClass) {
            case 'ready':
                icon = '<i class="bi bi-check-circle-fill result-icon" style="color:var(--success)"></i>';
                title = 'Your ID is Ready!';
                break;
            case 'approved':
                icon = '<i class="bi bi-check-circle-fill result-icon" style="color:var(--success)"></i>';
                title = 'Application Approved';
                break;
            case 'processing':
                icon = '<i class="bi bi-hourglass-split result-icon" style="color:var(--warning)"></i>';
                title = 'Still Processing';
                break;
            case 'pending':
                icon = '<i class="bi bi-hourglass-bottom result-icon" style="color:var(--warning)"></i>';
                title = 'Application Pending';
                break;
            case 'collected':
                icon = '<i class="bi bi-check2-all result-icon" style="color:var(--info)"></i>';
                title = 'Already Collected';
                break;
            case 'rejected':
                icon = '<i class="bi bi-x-circle-fill result-icon" style="color:var(--danger)"></i>';
                title = 'Application Rejected';
                break;
            default:
                icon = '<i class="bi bi-exclamation-circle-fill result-icon" style="color:var(--danger)"></i>';
                title = 'No Record Found';
        }

        var detailsHtml = '';
        if (data.applicant_name) {
            detailsHtml += '<dt>Applicant Name</dt><dd>' + escapeHtml(data.applicant_name) + '</dd>';
        }
        if (data.registration_center) {
            detailsHtml += '<dt>Registration Center</dt><dd>' + escapeHtml(data.registration_center) + '</dd>';
        }
        if (data.application_date) {
            detailsHtml += '<dt>Application Date</dt><dd>' + escapeHtml(data.application_date) + '</dd>';
        }
        if (data.collection_location) {
            detailsHtml += '<dt>Collection Location</dt><dd>' + escapeHtml(data.collection_location) + '</dd>';
        }
        if (data.last_updated) {
            detailsHtml += '<dt>Last Updated</dt><dd>' + escapeHtml(data.last_updated) + '</dd>';
        }

        var html = '<div class="result-card ' + statusClass + '">' +
            icon +
            '<div class="result-title">' + title + '</div>' +
            '<p>' + escapeHtml(data.message) + '</p>';

        if (detailsHtml) {
            html += '<dl class="result-details row">' + detailsHtml + '</dl>';
        }

        html += '</div>';

        container.innerHTML = html;
        container.style.display = 'block';
        container.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // ============================================================
    // Contact Form Handler
    // ============================================================
    function handleContactSubmit(e) {
        e.preventDefault();

        var name = document.getElementById('contactName').value.trim();
        var email = document.getElementById('contactEmail').value.trim();
        var subject = document.getElementById('contactSubject').value.trim();
        var message = document.getElementById('contactMessage').value.trim();
        var resultDiv = document.getElementById('contactResult');
        var submitBtn = e.target.querySelector('button[type="submit"]');

        if (!name || !email || !subject || !message) {
            showResult(resultDiv, 'Please fill in all fields.', 'danger');
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showResult(resultDiv, 'Please enter a valid email address.', 'danger');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

        var xhr = new XMLHttpRequest();
        xhr.open('POST', '/api/contact', true);
        xhr.setRequestHeader('Content-Type', 'application/json');

        xhr.onload = function () {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-send me-2"></i>Send Message';

            try {
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    showResult(resultDiv, 'Your message has been sent. We will get back to you soon.', 'success');
                    e.target.reset();
                } else {
                    showResult(resultDiv, response.message || 'Failed to send message.', 'danger');
                }
            } catch (err) {
                showResult(resultDiv, 'Service temporarily unavailable.', 'danger');
            }
        };

        xhr.onerror = function () {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-send me-2"></i>Send Message';
            showResult(resultDiv, 'Network error. Please try again.', 'danger');
        };

        xhr.send(JSON.stringify({
            name: name,
            email: email,
            subject: subject,
            message: message
        }));
    }

    // ============================================================
    // PWA Install Prompt
    // ============================================================
    var deferredPrompt = null;

    function setupInstallPrompt() {
        var installPrompt = document.getElementById('installPrompt');
        var installBtn = document.getElementById('installBtn');
        var dismissBtn = document.getElementById('dismissBtn');

        if (!installPrompt) return;

        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;

            setTimeout(function () {
                installPrompt.style.display = 'block';
            }, 30000);
        });

        if (installBtn) {
            installBtn.addEventListener('click', function () {
                installPrompt.style.display = 'none';

                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    deferredPrompt.userChoice.then(function (choiceResult) {
                        if (choiceResult.outcome === 'accepted') {
                            console.log('User accepted the install prompt');
                        }
                        deferredPrompt = null;
                    });
                }
            });
        }

        if (dismissBtn) {
            dismissBtn.addEventListener('click', function () {
                installPrompt.style.display = 'none';
                deferredPrompt = null;
            });
        }

        if (window.matchMedia('(display-mode: standalone)').matches ||
            window.navigator.standalone === true) {
            installPrompt.style.display = 'none';
        }
    }

    // ============================================================
    // Shake Animation on Error
    // ============================================================
    function shakeElement(el) {
        el.classList.add('is-invalid');
        el.style.animation = 'shake 0.4s ease';
        setTimeout(function () {
            el.style.animation = '';
        }, 400);
    }

    // ============================================================
    // Utility Functions
    // ============================================================
    function showResult(container, message, type) {
        if (!container) return;
        var iconMap = {
            danger: 'exclamation-circle',
            success: 'check-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        var icon = iconMap[type] || 'info-circle';
        var html = '<div class="alert alert-' + type + ' alert-result d-flex align-items-center gap-2">' +
            '<i class="bi bi-' + icon + ' fs-5"></i>' +
            '<span>' + escapeHtml(message) + '</span></div>';
        container.innerHTML = html;
        container.style.display = 'block';
    }

    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    // Add shake keyframes dynamically
    var shakeStyle = document.createElement('style');
    shakeStyle.textContent = '@keyframes shake { ' +
        '0%, 100% { transform: translateX(0); } ' +
        '20% { transform: translateX(-6px); } ' +
        '40% { transform: translateX(6px); } ' +
        '60% { transform: translateX(-4px); } ' +
        '80% { transform: translateX(4px); } ' +
        '}';
    document.head.appendChild(shakeStyle);

    // ============================================================
    // Neon Map — Dynamic Node Animations
    // ============================================================
    function initNeonMap() {
        var maps = document.querySelectorAll('.neon-map');
        if (!maps.length) return;

        maps.forEach(function (map) {
            var nodes = map.querySelectorAll('.neon-node');
            nodes.forEach(function (node, i) {
                node.addEventListener('mouseenter', function () {
                    var dot = node.querySelector('.neon-node-dot');
                    if (dot) {
                        dot.style.transform = 'scale(1.5)';
                        dot.style.boxShadow = '0 0 30px var(--cyan-glow)';
                    }
                });
                node.addEventListener('mouseleave', function () {
                    var dot = node.querySelector('.neon-node-dot');
                    if (dot) {
                        dot.style.transform = '';
                        dot.style.boxShadow = '';
                    }
                });
            });
        });
    }

    // ============================================================
    // Sparklines — Animated Bar Charts
    // ============================================================
    function initSparklines() {
        var sparklines = document.querySelectorAll('.sparkline');

        if (!('IntersectionObserver' in window)) {
            sparklines.forEach(function (sl) { animateSparkline(sl); });
            return;
        }

        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateSparkline(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        sparklines.forEach(function (sl) {
            observer.observe(sl);
        });
    }

    function animateSparkline(container) {
        var bars = container.querySelectorAll('.sparkline-bar');
        bars.forEach(function (bar, i) {
            var targetHeight = bar.style.height || '50%';
            bar.style.transition = 'none';
            bar.style.height = '2px';
            setTimeout(function () {
                bar.style.transition = 'height 0.5s cubic-bezier(0.22, 1, 0.36, 1)';
                bar.style.transitionDelay = (i * 0.04) + 's';
                bar.style.height = targetHeight;
            }, 50);
        });
    }

    // ============================================================
    // Global Nodes — Live Activity Visualization
    // ============================================================
    function initGlobalNodes() {
        var container = document.querySelector('.global-nodes');
        if (!container) return;

        var links = container.querySelectorAll('.global-link');
        var traffic = container.querySelectorAll('.global-traffic');

        // Randomly stagger traffic particles for organic feel
        traffic.forEach(function (t) {
            var delay = Math.random() * 3;
            t.style.animationDelay = delay + 's';
        });

        // Pulse link opacity randomly
        links.forEach(function (link) {
            var duration = 3 + Math.random() * 2;
            link.style.animation = 'linkPulse ' + duration + 's ease-in-out infinite';
            link.style.animationDelay = (Math.random() * 2) + 's';
        });

        // Hover effect on nodes
        var nodes = container.querySelectorAll('.global-node');
        nodes.forEach(function (node) {
            node.addEventListener('mouseenter', function () {
                var dot = node.querySelector('.global-node-dot');
                var label = node.querySelector('.global-node-label');
                if (dot) {
                    dot.style.transform = 'scale(1.8)';
                    dot.style.boxShadow = '0 0 30px var(--cyan-glow)';
                }
                if (label) label.style.color = 'var(--text-primary)';
            });
            node.addEventListener('mouseleave', function () {
                var dot = node.querySelector('.global-node-dot');
                var label = node.querySelector('.global-node-label');
                if (dot) {
                    dot.style.transform = '';
                    dot.style.boxShadow = '';
                }
                if (label) label.style.color = '';
            });
        });
    }

    // ============================================================
    // Telemetry Clock — Live Timestamp
    // ============================================================
    function initTelemetryClock() {
        var clocks = document.querySelectorAll('.telemetry-timestamp');
        var healthTs = document.getElementById('healthTimestamp');

        function updateClock() {
            var now = new Date();
            var timeStr = now.toISOString().replace('T', ' ').substring(0, 19) + ' UTC';
            clocks.forEach(function (el) {
                el.innerHTML = '<span class="status-dot live" style="width:5px;height:5px;vertical-align:middle;margin-right:4px;"></span> ' + timeStr;
            });
            if (healthTs) {
                healthTs.textContent = timeStr;
            }
        }

        updateClock();
        setInterval(updateClock, 5000);
    }

    // ============================================================
    // LOADING SCREEN — Full-Screen Splash with Brand Animation
    // ============================================================
    function initLoadingScreen() {
        // Only show on initial page load, not on subsequent navigations
        if (sessionStorage.getItem('idready_loaded')) return;

        var screen = document.createElement('div');
        screen.className = 'loading-screen';
        screen.innerHTML =
            '<div class="loading-brand">' +
                '<div class="loading-logo">' +
                    '<svg viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                        '<rect x="64" y="112" width="384" height="288" rx="32" fill="none" stroke="url(#loadGrad)" stroke-width="10"/>' +
                        '<rect x="96" y="160" width="56" height="40" rx="6" fill="none" stroke="url(#loadGrad)" stroke-width="3" opacity="0.4"/>' +
                        '<rect x="172" y="164" width="200" height="10" rx="5" fill="url(#loadGrad)" opacity="0.4"/>' +
                        '<rect x="172" y="184" width="140" height="10" rx="5" fill="url(#loadGrad)" opacity="0.2"/>' +
                        '<circle cx="136" cy="288" r="40" fill="none" stroke="url(#loadGrad)" stroke-width="4" opacity="0.3"/>' +
                        '<rect x="196" y="264" width="180" height="8" rx="4" fill="url(#loadGrad)" opacity="0.3"/>' +
                        '<rect x="196" y="284" width="120" height="8" rx="4" fill="url(#loadGrad)" opacity="0.2"/>' +
                        '<rect x="196" y="304" width="160" height="8" rx="4" fill="url(#loadGrad)" opacity="0.15"/>' +
                        '<path d="M232 280 L264 316 L336 240" fill="none" stroke="url(#loadGrad)" stroke-width="24" stroke-linecap="round" stroke-linejoin="round"/>' +
                        '<defs>' +
                            '<linearGradient id="loadGrad" x1="0%" y1="0%" x2="100%" y2="100%">' +
                                '<stop offset="0%" style="stop-color:#0ea5e9"/>' +
                                '<stop offset="100%" style="stop-color:#14b8a6"/>' +
                            '</linearGradient>' +
                        '</defs>' +
                    '</svg>' +
                '</div>' +
                '<div class="loading-title">IDReady</div>' +
                '<div class="loading-subtitle">National ID Status</div>' +
            '</div>' +
            '<div class="loading-ring">' +
                '<div class="loading-ring-circle"></div>' +
                '<div class="loading-ring-circle"></div>' +
                '<div class="loading-ring-circle"></div>' +
                '<div class="loading-ring-center"></div>' +
            '</div>' +
            '<div class="loading-progress-track">' +
                '<div class="loading-progress-bar"></div>' +
            '</div>' +
            '<div class="loading-status-text">Initializing secure connection...</div>';

        document.body.appendChild(screen);

        var statusTexts = [
            'Initializing secure connection...',
            'Establishing encrypted tunnel...',
            'Authenticating node access...',
            'Syncing distributed ledger...',
            'Ready.'
        ];
        var statusEl = screen.querySelector('.loading-status-text');
        var step = 0;

        var statusInterval = setInterval(function () {
            step++;
            if (step < statusTexts.length && statusEl) {
                statusEl.textContent = statusTexts[step];
            }
        }, 450);

        // Fade out after animation completes
        setTimeout(function () {
            screen.classList.add('hidden');
            clearInterval(statusInterval);
            sessionStorage.setItem('idready_loaded', '1');
            // Remove from DOM after transition
            setTimeout(function () {
                if (screen.parentNode) screen.parentNode.removeChild(screen);
            }, 700);
        }, 2200);
    }

    // ============================================================
    // TOP PROGRESS BAR — for AJAX and page transitions
    // ============================================================
    var progressBar = null;

    function showProgress() {
        if (!progressBar) {
            progressBar = document.createElement('div');
            progressBar.className = 'top-progress';
            document.body.appendChild(progressBar);
        }
        // Force reflow then set to 30%
        progressBar.style.width = '0%';
        progressBar.offsetHeight;
        progressBar.style.width = '30%';
    }

    function completeProgress() {
        if (!progressBar) return;
        progressBar.style.width = '100%';
        setTimeout(function () {
            progressBar.style.width = '0%';
        }, 400);
    }

    function initTopProgress() {
        // Show progress on all AJAX requests
        var origOpen = XMLHttpRequest.prototype.open;
        XMLHttpRequest.prototype.open = function () {
            this.addEventListener('loadstart', function () {
                // Don't show for every request — too noisy
            });
            this.addEventListener('loadend', function () {
                // completed
            });
            return origOpen.apply(this, arguments);
        };

        // Show progress on page link clicks
        document.addEventListener('click', function (e) {
            var link = e.target.closest('a');
            if (link && link.href && !link.href.startsWith('#') && !link.href.startsWith('javascript')) {
                var sameOrigin = link.href.indexOf(window.location.origin) === 0 ||
                                link.href.indexOf('/') === 0;
                if (sameOrigin && !link.hasAttribute('download')) {
                    showProgress();
                }
            }
        });
    }

    // ============================================================
    // SEARCH BAR — Expand, Glow, Ripple, Typing Cursor
    // ============================================================
    function initSearchAnimations() {
        var searchInputs = document.querySelectorAll(
            'input[type="text"][placeholder*="Search"], ' +
            'input[type="text"][placeholder*="ID"], ' +
            'input[type="search"], ' +
            '#searchRecords, #nationalId, #quickIdInput'
        );

        searchInputs.forEach(function (input) {
            // Wrap in search-bar-wrapper if not already
            var wrapper = input.closest('.search-bar-wrapper');
            if (!wrapper) {
                wrapper = document.createElement('div');
                wrapper.className = 'search-bar-wrapper';
                input.parentNode.insertBefore(wrapper, input);
                wrapper.appendChild(input);
            }

            // Add search icon
            var icon = wrapper.querySelector('.search-icon');
            if (!icon) {
                icon = document.createElement('i');
                icon.className = 'bi bi-search search-icon';
                wrapper.insertBefore(icon, input);
            }

            // Add glow overlay
            var glow = wrapper.querySelector('.search-glow');
            if (!glow) {
                glow = document.createElement('div');
                glow.className = 'search-glow';
                wrapper.appendChild(glow);
            }

            // Typing cursor indicator
            var cursor = wrapper.querySelector('.search-cursor');
            if (!cursor) {
                cursor = document.createElement('span');
                cursor.className = 'search-cursor';
                wrapper.appendChild(cursor);
            }

            // Ripple on focus
            input.addEventListener('focus', function (e) {
                wrapper.classList.add('is-typing');
                createRipple(wrapper, e);
            });

            input.addEventListener('blur', function () {
                wrapper.classList.remove('is-typing');
            });

            // Update typing state
            input.addEventListener('input', function () {
                if (this.value.length > 0) {
                    wrapper.classList.add('has-text');
                } else {
                    wrapper.classList.remove('has-text');
                }
            });
        });
    }

    function createRipple(container, e) {
        var rect = container.getBoundingClientRect();
        var ripple = document.createElement('span');
        ripple.className = 'search-ripple';
        var size = 30;
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = ((e.clientX || e.pageX) - rect.left - size/2) + 'px';
        ripple.style.top = ((e.clientY || e.pageY) - rect.top - size/2) + 'px';
        container.appendChild(ripple);
        setTimeout(function () {
            if (ripple.parentNode) ripple.parentNode.removeChild(ripple);
        }, 600);
    }

    // ============================================================
    // CURSOR GLOW & TRAIL — Ambient Mouse Following
    // ============================================================
    function initCursorEffects() {
        // Skip on touch devices
        if ('ontouchstart' in window || navigator.maxTouchPoints > 0) return;

        var glow = document.createElement('div');
        glow.className = 'cursor-glow';
        document.body.appendChild(glow);

        var dot = document.createElement('div');
        dot.className = 'cursor-dot';
        document.body.appendChild(dot);

        var trails = [];
        var maxTrails = 8;

        for (var i = 0; i < maxTrails; i++) {
            var t = document.createElement('div');
            t.className = 'cursor-trail';
            document.body.appendChild(t);
            trails.push(t);
        }

        var trailIndex = 0;
        var mouseX = -200, mouseY = -200;
        var glowX = -200, glowY = -200;
        var isVisible = false;

        document.addEventListener('mousemove', function (e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
            isVisible = true;

            // Dot follows instantly
            dot.style.left = mouseX + 'px';
            dot.style.top = mouseY + 'px';
            dot.classList.remove('hidden');

            glow.classList.remove('hidden');

            // Trail
            var trail = trails[trailIndex % maxTrails];
            trail.style.left = mouseX + 'px';
            trail.style.top = mouseY + 'px';
            trail.style.opacity = '0.5';
            trail.style.transition = 'opacity 0.5s ease, left 0.1s ease, top 0.1s ease';
            trailIndex++;

            // Fade out trails
            setTimeout(function () {
                trail.style.opacity = '0';
            }, 100);
        });

        // Smooth glow follow with lag
        function animateGlow() {
            glowX += (mouseX - glowX) * 0.08;
            glowY += (mouseY - glowY) * 0.08;
            glow.style.left = glowX + 'px';
            glow.style.top = glowY + 'px';
            requestAnimationFrame(animateGlow);
        }
        animateGlow();

        // Hide on leave
        document.addEventListener('mouseleave', function () {
            dot.classList.add('hidden');
            glow.classList.add('hidden');
            isVisible = false;
        });

        // Hide on interactive elements that have their own cursor
        document.addEventListener('mouseover', function (e) {
            var tag = e.target.tagName;
            if (tag === 'A' || tag === 'BUTTON' || tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
                dot.style.width = '4px';
                dot.style.height = '4px';
                dot.style.background = 'var(--teal)';
            } else {
                dot.style.width = '6px';
                dot.style.height = '6px';
                dot.style.background = 'var(--cyan)';
            }
        });
    }

    // ============================================================
    // PARALLAX SCROLLING — Depth Movement
    // ============================================================
    function initParallax() {
        var layers = document.querySelectorAll('.parallax-layer');
        if (!layers.length) return;

        var ticking = false;

        window.addEventListener('scroll', function () {
            if (!ticking) {
                requestAnimationFrame(function () {
                    var scrollY = window.scrollY;
                    layers.forEach(function (layer) {
                        var speed = parseFloat(layer.getAttribute('data-speed')) || 0.15;
                        var yOffset = scrollY * speed;
                        layer.style.transform = 'translateY(' + yOffset + 'px)';
                    });
                    ticking = false;
                });
                ticking = true;
            }
        });

        // Mouse parallax for hero sections
        var hero = document.querySelector('.hero');
        if (hero) {
            var orbs = hero.querySelectorAll('.hero-orb-cyan, .hero-orb-purple');
            hero.addEventListener('mousemove', function (e) {
                var rect = hero.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                orbs.forEach(function (orb) {
                    var depth = orb.classList.contains('hero-orb-cyan') ? 15 : 10;
                    orb.style.transform = 'translate(' + (x * depth) + 'px, ' + (y * depth) + 'px)';
                });
            });

            hero.addEventListener('mouseleave', function () {
                orbs.forEach(function (orb) {
                    orb.style.transform = '';
                });
            });
        }
    }

    // ============================================================
    // MAGNETIC BUTTONS — Pull toward cursor
    // ============================================================
    function initMagneticButtons() {
        var magneticEls = document.querySelectorAll(
            '.btn-cyan, .btn-primary, .btn-ghost, .navbar-brand, .step-card, .feature-card'
        );

        magneticEls.forEach(function (el) {
            var wrap = document.createElement('span');
            wrap.className = 'magnetic-wrap';
            el.parentNode.insertBefore(wrap, el);
            wrap.appendChild(el);

            el.addEventListener('mousemove', function (e) {
                var rect = el.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;
                var strength = 0.3;
                wrap.style.transform = 'translate(' + (x * strength) + 'px, ' + (y * strength) + 'px)';
            });

            el.addEventListener('mouseleave', function () {
                wrap.style.transform = '';
            });
        });
    }

    // ============================================================
    // AMBIENT FLOATING PARTICLES — Background Atmosphere
    // ============================================================
    function initAmbientParticles() {
        var container = document.querySelector('.hero') || document.body;
        var count = 20;

        for (var i = 0; i < count; i++) {
            var p = document.createElement('div');
            p.className = 'ambient-particle';
            p.style.left = Math.random() * 100 + '%';
            p.style.top = Math.random() * 100 + '%';
            p.style.animationDuration = (8 + Math.random() * 12) + 's';
            p.style.animationDelay = (Math.random() * 10) + 's';
            p.style.width = (2 + Math.random() * 3) + 'px';
            p.style.height = p.style.width;
            var colors = ['var(--cyan)', 'var(--teal)', 'var(--purple)'];
            p.style.background = colors[Math.floor(Math.random() * colors.length)];
            container.appendChild(p);
        }
    }

    // ============================================================
    // TILT CARDS — 3D Perspective on Hover
    // ============================================================
    function initTiltCards() {
        var cards = document.querySelectorAll('.step-card, .feature-card, .content-card, .status-card');
        if (!cards.length) return;

        cards.forEach(function (card) {
            card.classList.add('tilt-card');

            card.addEventListener('mousemove', function (e) {
                var rect = card.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                var rotateY = x * 8;
                var rotateX = -y * 8;
                card.style.transform = 'perspective(1000px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg)';
            });

            card.addEventListener('mouseleave', function () {
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg)';
            });
        });
    }

    // ============================================================
    // ATTRACTION FIELDS — Interactive Pull Zones
    // ============================================================
    function initAttractionFields() {
        var fields = document.querySelectorAll('.attraction-field');
        if (!fields.length) return;

        fields.forEach(function (field) {
            var attractables = field.querySelectorAll('.attractable');

            field.addEventListener('mousemove', function (e) {
                var rect = field.getBoundingClientRect();
                var mx = e.clientX - rect.left;
                var my = e.clientY - rect.top;

                attractables.forEach(function (el) {
                    var eRect = el.getBoundingClientRect();
                    var ex = eRect.left - rect.left + eRect.width / 2;
                    var ey = eRect.top - rect.top + eRect.height / 2;
                    var dx = mx - ex;
                    var dy = my - ey;
                    var dist = Math.sqrt(dx * dx + dy * dy);
                    var maxDist = 200;

                    if (dist < maxDist && dist > 0) {
                        var strength = (1 - dist / maxDist) * 8;
                        var angle = Math.atan2(dy, dx);
                        el.style.transform = 'translate(' + (Math.cos(angle) * strength) + 'px, ' + (Math.sin(angle) * strength) + 'px)';
                    } else {
                        el.style.transform = '';
                    }
                });
            });

            field.addEventListener('mouseleave', function () {
                attractables.forEach(function (el) {
                    el.style.transform = '';
                });
            });
        });
    }

    // ============================================================
    // ORBITAL SYSTEMS — Rotating Elements
    // ============================================================
    function initOrbitalSystems() {
        var systems = document.querySelectorAll('.orbital-system');
        if (!systems.length) return;

        systems.forEach(function (system) {
            var rings = system.querySelectorAll('.orbital-ring');
            rings.forEach(function (ring, ri) {
                var dot = ring.querySelector('.orbital-ring-dot');
                if (!dot) {
                    dot = document.createElement('span');
                    dot.className = 'orbital-ring-dot';
                    ring.appendChild(dot);
                }
                // Position dot at top of ring
                dot.style.top = '-2px';
                dot.style.left = '50%';
                dot.style.marginLeft = '-2px';
            });
        });
    }

    // ============================================================
    // GRADIENT TEXT — Animated Shimmer
    // ============================================================
    function initGradientText() {
        var titles = document.querySelectorAll('.hero-title, .section-title');
        titles.forEach(function (title) {
            // Apply animated gradient class
            title.classList.add('gradient-text-animated');
        });
    }

    // ============================================================
    // GLITCH TEXT — Subtle Distortion on Hover
    // ============================================================
    function initGlitchText() {
        var glitchEls = document.querySelectorAll('.hero-title, .section-title');
        glitchEls.forEach(function (el) {
            el.classList.add('glitch-text');
            el.setAttribute('data-text', el.textContent);
        });
    }

    // ============================================================
    // RIPPLE BURST — Click Ripple Effect
    // ============================================================
    function initRippleBurst() {
        var rippleTargets = document.querySelectorAll('.btn, .step-card, .feature-card, .navbar-brand');

        rippleTargets.forEach(function (target) {
            target.addEventListener('click', function (e) {
                var rect = target.getBoundingClientRect();
                var burst = document.createElement('span');
                burst.className = 'ripple-burst';
                var size = Math.max(rect.width, rect.height) * 0.6;
                burst.style.width = burst.style.height = size + 'px';
                burst.style.left = (e.clientX - rect.left - size/2) + 'px';
                burst.style.top = (e.clientY - rect.top - size/2) + 'px';
                target.style.position = 'relative';
                target.style.overflow = 'hidden';
                target.appendChild(burst);
                setTimeout(function () {
                    if (burst.parentNode) burst.parentNode.removeChild(burst);
                }, 800);
            });
        });
    }

    // ============================================================
    // NAVIGATION SLIDESHOW
    // ============================================================
    function initNavSlideshow() {
        var container = document.getElementById('navSlideshow');
        if (!container) return;
        var track = document.getElementById('navSlideTrack');
        var slides = track.querySelectorAll('.nav-slide');
        var dots = document.querySelectorAll('.nav-slide-dot');
        var sectorLabel = document.getElementById('navSlideSector');
        var currentIndex = -1;
        var timer = null;
        var isPaused = false;
        var sectors = [
            'SEC-PRIME | CT-01',
            'SEC-STATUS | CT-02',
            'SEC-MISSION | CT-03',
            'SEC-CONTACT | CT-04',
            'SEC-PRIVACY | CT-05'
        ];

        // Find active slide
        slides.forEach(function (s, i) {
            if (s.classList.contains('active')) {
                currentIndex = i;
                s.style.display = 'flex';
            } else {
                s.style.display = 'none';
            }
        });
        if (currentIndex === -1) { currentIndex = 0; slides[0].style.display = 'flex'; }

        function showSlide(index) {
            if (index === currentIndex) return;
            slides.forEach(function (s, i) {
                if (i === index) {
                    s.style.display = 'flex';
                    s.classList.add('active');
                    s.style.animation = 'none';
                    void s.offsetHeight;
                    s.style.animation = 'navSlideIn 0.5s ease forwards';
                } else {
                    s.classList.remove('active');
                    s.style.animation = 'none';
                    void s.offsetHeight;
                    s.style.animation = 'navSlideOut 0.35s ease forwards';
                    setTimeout(function () { s.style.display = 'none'; }, 350);
                }
            });
            dots.forEach(function (d, i) {
                d.classList.toggle('active', i === index);
            });
            currentIndex = index;
            if (sectorLabel) sectorLabel.textContent = sectors[index];
        }

        // Dot clicks
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var idx = parseInt(this.getAttribute('data-index'));
                isPaused = true;
                showSlide(idx);
                clearTimeout(timer);
                timer = setTimeout(function () { isPaused = false; }, 5000);
            });
        });

        // Slide clicks (navigate)
        slides.forEach(function (slide) {
            slide.addEventListener('click', function () {
                // Navigation handled by the <a> tag
            });
        });

        // Auto-rotate
        function autoRotate() {
            if (isPaused) { timer = setTimeout(autoRotate, 2000); return; }
            var next = (currentIndex + 1) % slides.length;
            showSlide(next);
            timer = setTimeout(autoRotate, 4500);
        }

        // Pause on hover
        container.addEventListener('mouseenter', function () { isPaused = true; clearTimeout(timer); });
        container.addEventListener('mouseleave', function () {
            isPaused = false;
            clearTimeout(timer);
            timer = setTimeout(autoRotate, 3000);
        });

        // Start auto-rotation after initial delay
        timer = setTimeout(autoRotate, 4000);
    }

})();
