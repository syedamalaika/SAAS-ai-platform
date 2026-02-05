<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Anti-Gravity | Intelligent Simulation Platform</title>
    <link rel="stylesheet" href="public/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <nav>
            <div class="logo">ANTI-GRAVITY <span style="font-weight: 400">AI</span></div>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#simulations">Simulations</a>
                <a href="#pricing">Pricing</a>
                <a href="views/auth/login.php">Login</a>
                <a href="views/auth/register.php" class="btn-primary">Start Free Trial</a>
            </div>
        </nav>

        <header class="hero">
            <h1>Master Gravity with <span>AI Precision</span></h1>
            <p>Optimize force reduction, load balancing, and energy consumption using our next-generation intelligent simulation engine.</p>
            <div class="hero-btns">
                <a href="views/auth/register.php" class="btn-primary">Get Started Now</a>
                <a href="#demo" style="margin-left: 20px; color: var(--text-muted); text-decoration: none;">View Live Demo <i class="fas fa-play"></i></a>
            </div>

            <div class="ai-visualizer" id="simulation-canvas">
                <!-- Simulation placeholder or canvas will go here -->
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                    <i class="fas fa-atom fa-spin" style="font-size: 3rem; color: var(--primary); margin-bottom: 20px;"></i>
                    <h3>Simulation Engine Initializing...</h3>
                </div>
            </div>
        </header>

        <section id="features" class="features">
            <div class="feature-card">
                <i class="fas fa-microchip"></i>
                <h3>AI-Driven Logic</h3>
                <p>Advanced neural networks analyze force vectors to recommend optimal load balancing configurations.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-shield-halved"></i>
                <h3>Multi-Tenant Isolation</h3>
                <p>Enterprise-grade security ensures your simulation data is isolated and protected at all times.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-bolt"></i>
                <h3>Energy Optimization</h3>
                <p>Reduce system energy consumption by up to 40% through AI-guided structural adjustments.</p>
            </div>
        </section>

        <section id="cta" style="background: linear-gradient(to right, var(--primary-dark), var(--bg-card)); padding: 80px; border-radius: 20px; text-align: center; margin-bottom: 100px;">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Ready to defy physics?</h2>
            <p style="margin-bottom: 40px; opacity: 0.8;">Join 500+ engineering firms using Anti-Gravity AI.</p>
            <a href="views/auth/register.php" class="btn-primary" style="background: white; color: var(--primary-dark);">Create Your Account</a>
        </section>

        <footer style="padding: 40px 0; border-top: 1px solid rgba(255, 255, 255, 0.1); text-align: center; color: var(--text-muted);">
            <p>&copy; 2026 AI Anti-Gravity Intelligent Simulation Platform. All rights reserved.</p>
        </footer>
    </div>

    <script src="public/js/main.js"></script>
</body>
</html>
