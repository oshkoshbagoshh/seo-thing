<?php
declare(strict_types=1);


; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Platform - Analyze Your Website Performance</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">
                <i class="bi bi-graph-up me-2"></i>SEO Platform
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.html">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-2" href="register.html">Get Started</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section bg-gradient text-white py-5">
        <div class="container">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Analyze Your Website's SEO Performance
                    </h1>
                    <p class="lead mb-4">
                        Get comprehensive SEO audits, performance insights, and actionable recommendations to improve
                        your website's search rankings.
                    </p>

                    <!-- Free Audit Form -->
                    <div class="card shadow-lg">
                        <div class="card-body">
                            <h5 class="card-title text-dark">Start Your Free Audit</h5>
                            <form id="freeAuditForm">
                                <div class="input-group mb-3">
                                    <input type="url" class="form-control" id="auditUrl"
                                        placeholder="https://yourwebsite.com" required>
                                    <button class="btn btn-primary" type="submit" id="auditBtn">
                                        <span class="spinner-border spinner-border-sm d-none me-2"></span>
                                        Analyze Now
                                    </button>
                                </div>
                            </form>
                            <small class="text-muted">No signup required • Results in 30 seconds</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="https://via.placeholder.com/500x400/007bff/ffffff?text=SEO+Dashboard"
                            class="img-fluid rounded shadow" alt="SEO Dashboard">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="display-5 fw-bold">Powerful SEO Analysis Tools</h2>
                    <p class="lead text-muted">Everything you need to optimize your website's performance</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3">
                                <i class="bi bi-search fs-3"></i>
                            </div>
                            <h5 class="card-title">SEO Analysis</h5>
                            <p class="card-text">Comprehensive SEO audit covering meta tags, headings, content
                                structure, and technical SEO factors.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="feature-icon bg-success text-white rounded-circle mx-auto mb-3">
                                <i class="bi bi-speedometer2 fs-3"></i>
                            </div>
                            <h5 class="card-title">Performance Monitoring</h5>
                            <p class="card-text">Track page load times, Core Web Vitals, and performance metrics that
                                impact user experience.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <div class="feature-icon bg-info text-white rounded-circle mx-auto mb-3">
                                <i class="bi bi-file-earmark-text fs-3"></i>
                            </div>
                            <h5 class="card-title">Detailed Reports</h5>
                            <p class="card-text">Get actionable insights with detailed PDF reports and recommendations
                                for improvement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>SEO Platform</h5>
                    <p class="mb-0">Helping websites rank better since 2024.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2024 SEO Platform. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="js/utils.js"></script>
    <script src="js/api.js"></script>
    <script>
        // Free audit form handler
        document.getElementById('freeAuditForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const url = document.getElementById('auditUrl').value;
            const btn = document.getElementById('auditBtn');
            const spinner = btn.querySelector('.spinner-border');

            // Show loading state
            btn.disabled = true;
            spinner.classList.remove('d-none');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Analyzing...';

            try {
                const response = await API.post('/audits/free', {
                    url
                });

                if (response.success) {
                    // Redirect to audit results
                    window.location.href = `audit-details.html?id=${response.data.id}`;
                } else {
                    showToast('Error', response.error || 'Failed to create audit', 'error');
                }
            } catch (error) {
                showToast('Error', 'Failed to analyze website. Please try again.', 'error');
            } finally {
                // Reset button
                btn.disabled = false;
                spinner.classList.add('d-none');
                btn.innerHTML = 'Analyze Now';
            }
        });
    </script>
</body>

</html>