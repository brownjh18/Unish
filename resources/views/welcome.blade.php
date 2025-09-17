<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Unish – Universal School Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; min-height: 100vh;
            display: flex; align-items: center; text-align: center;
            position: relative; overflow: hidden;
        }
        .hero h1 { font-size: 3.5rem; font-weight: bold; margin-bottom: 1rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        .hero p { font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.9; }
        .btn-custom, .btn-outline-custom {
            font-weight: bold; border-radius: 30px; padding: 12px 30px; transition: all 0.3s ease;
            text-decoration: none; display: inline-block; border: 2px solid #fff;
        }
        .btn-custom { background: #fff; color: #667eea; }
        .btn-custom:hover { background: transparent; color: #fff; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .btn-outline-custom { background: transparent; color: #fff; }
        .btn-outline-custom:hover { background: #fff; color: #667eea; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .features { padding: 80px 0; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); }
        .feature-box { background: white; border-radius: 20px; padding: 40px 30px; box-shadow: 0px 10px 30px rgba(0,0,0,0.1); transition: all 0.3s ease; }
        .feature-box:hover { transform: translateY(-15px); box-shadow: 0px 20px 40px rgba(0,0,0,0.15); }
        .feature-box h4 { color: #667eea; font-weight: bold; margin-bottom: 20px; font-size: 1.5rem; }
        .about { padding: 80px 0; background: white; }
        .contact { padding: 80px 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; position: relative; }
        footer { background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: #ecf0f1; padding: 30px 0; text-align: center; position: relative; }
        .navbar { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(0,0,0,0.1); position: fixed; top: 0; left: 0; right: 0; z-index: 1000; }
        .navbar-brand { font-weight: bold; font-size: 1.5rem; color: #667eea !important; }
        .btn-navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 25px; padding: 8px 20px; font-weight: 500; transition: all 0.3s ease; }
        .btn-navbar:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); color: white; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-university me-2"></i> Unish </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item ms-3"><a href="{{ route('login') }}" class="btn btn-navbar">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Welcome to Unish</h1>
            <p>The universal school portal for Primary, Secondary & Tertiary institutions. Manage academics, payments, and resources all in one place.</p>
            <div class="mt-4">
                <a href="{{ route('register') }}" class="btn-custom me-3">Get Started</a>
                <a href="#features" class="btn-outline-custom">Learn More</a>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features text-center" id="features">
        <div class="container">
            <h2>Why Choose Unish?</h2>
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                        <h4>For Students</h4>
                        <p>Access courses, assignments, study materials & performance reports. Learn anytime, anywhere with ease.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="fas fa-chalkboard-teacher fa-3x text-success mb-3"></i>
                        <h4>For Teachers</h4>
                        <p>Deliver lectures, grade assignments, and manage students effectively with built-in teaching tools.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <i class="fas fa-school fa-3x text-warning mb-3"></i>
                        <h4>For Admins</h4>
                        <p>Handle student management, subscriptions, fee payments & institution-wide resources with full control.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about text-center" id="about">
        <div class="container">
            <h2>About Unish</h2>
            <p>
                Unish is a subscription-based, multi-tenant school portal designed for Primary, Secondary, and Tertiary institutions.  
                It empowers schools to manage academics, payments, and communication on a unified platform — making education more accessible, engaging, and efficient.
            </p>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="contact text-center" id="contact">
        <div class="container">
            <h2>Contact Us</h2>
            <p class="mt-3"><i class="fas fa-envelope me-2"></i> support@unishportal.com</p>
            <p><i class="fas fa-phone me-2"></i> +256 760 255970</p>
            <p class="mt-4">Our support team is available 24/7 to help your institution onboard and grow with Unish.</p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} Unish Portal. All Rights Reserved.</p>
            <p>Made with <i class="fas fa-heart text-danger"></i> for Education</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Smooth Scroll -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>
</body>
</html>
