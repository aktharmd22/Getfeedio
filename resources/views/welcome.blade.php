<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedtrack – Customer Feedback Made Simple</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        .hero-section {
            background: linear-gradient(135deg, #0052ff, #00c6ff);
            color: white;
            padding: 120px 0;
        }
        .feature-box {
            padding: 30px;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: 0.3s ease-in-out;
        }
        .feature-box:hover { transform: translateY(-5px); }
        .pricing-card {
            border-radius: 20px;
            transition: 0.3s ease;
        }
        .pricing-card:hover { transform: scale(1.05); }
        footer {
            background: #0d0d0d;
            color: #bdbdbd;
            padding: 40px 0;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Feedtrack</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navmenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-2"><a href="#features" class="nav-link">Features</a></li>
                <li class="nav-item mx-2"><a href="#pricing" class="nav-link">Pricing</a></li>
                <li class="nav-item mx-2"><a href="#contact" class="nav-link">Contact</a></li>
                <li class="nav-item mx-2">
                    <a href="/login" class="btn btn-outline-primary">Login</a>
                </li>
                <li class="nav-item mx-2">
                    <a href="/register" class="btn btn-primary">Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Collect Better Feedback. Improve Faster.</h1>
        <p class="lead mt-3">
            Feedtrack helps businesses capture customer feedback effortlessly and turn insights into actions.
        </p>
        <a href="/register" class="btn btn-light btn-lg mt-4">
            Get Started Free →
        </a>
    </div>
</section>

<!-- FEATURES -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Feedtrack?</h2>
            <p class="text-muted">Powerful tools to understand your customers.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box text-center">
                    <h4>📊 Real-time Analytics</h4>
                    <p class="text-muted">Track feedback trends instantly with live dashboards.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box text-center">
                    <h4>📝 Smart Surveys</h4>
                    <p class="text-muted">Create engaging surveys with branching logic and auto-forms.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box text-center">
                    <h4>⚡ Automations</h4>
                    <p class="text-muted">Send automated follow-ups via WhatsApp, Email & SMS.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRICING -->
<section id="pricing" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Simple, Transparent Pricing</h2>
            <p class="text-muted">Choose the plan that suits your business.</p>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="pricing-card p-4 bg-white shadow-sm">
                    <h4 class="fw-bold">Starter</h4>
                    <h2 class="mt-3">₹0</h2>
                    <p class="text-muted">Best for beginners</p>
                    <ul>
                        <li>50 Feedbacks / month</li>
                        <li>Email Support</li>
                    </ul>
                    <a href="/register" class="btn btn-primary w-100">Start Free</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="pricing-card p-4 bg-white shadow-sm">
                    <h4 class="fw-bold">Pro</h4>
                    <h2 class="mt-3">₹499 / month</h2>
                    <p class="text-muted">Best for small businesses</p>
                    <ul>
                        <li>Unlimited Feedback</li>
                        <li>WhatsApp Integration</li>
                        <li>Analytics Dashboard</li>
                    </ul>
                    <a href="/register" class="btn btn-primary w-100">Upgrade</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Get in Touch</h2>
            <p class="text-muted">Have questions? We're here to help.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <form>
                    <input type="text" class="form-control mb-3" placeholder="Your Name">
                    <input type="email" class="form-control mb-3" placeholder="Your Email">
                    <textarea class="form-control mb-3" rows="4" placeholder="Your Message"></textarea>
                    <button class="btn btn-primary w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
    <p>© 2025 Feedtrack. All rights reserved.</p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
