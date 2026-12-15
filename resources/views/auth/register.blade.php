<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>(function(){try{var s=localStorage.getItem('theme');var d=s?s==='dark':(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches);document.documentElement.classList.toggle('dark',d);}catch(e){}})();</script>
    <title>Register - Unish</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0; padding: 0; min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .auth-container {
            display: flex;
            width: 100%;
            max-width: 1200px;
            min-height: 650px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
            position: relative;
        }
        .auth-left::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="register-pattern" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23register-pattern)"/></svg>');
            pointer-events: none;
        }
        .auth-left h1 { font-size: 2.5rem; font-weight: bold; margin-bottom: 20px; text-align: center; position: relative; z-index: 1; }
        .auth-left p { font-size: 1.1rem; text-align: center; opacity: 0.9; line-height: 1.6; position: relative; z-index: 1; }
        .auth-right { flex: 1; padding: 40px; display: flex; flex-direction: column; justify-content: center; }
        .auth-header { text-align: center; margin-bottom: 30px; }
        .auth-header h2 { font-size: 2rem; font-weight: bold; color: #333; margin-bottom: 10px; }
        .auth-header p { color: #666; font-size: 0.95rem; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; color: #333; margin-bottom: 8px; font-size: 0.9rem; }
        .form-input {
            width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 12px;
            font-size: 1rem; transition: all 0.3s ease; background: #f8f9fa;
        }
        .form-input:focus {
            outline: none; border-color: #667eea; background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .form-input.error { border-color: #e74c3c; }
        .error-message { color: #e74c3c; font-size: 0.85rem; margin-top: 5px; }
        .btn-primary-custom {
            width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; border: none; border-radius: 12px; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease; text-align: center; margin-top: 10px;
        }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3); }
        .auth-links { text-align: center; margin-top: 15px; }
        .auth-links a { color: #667eea; text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: color 0.3s ease; }
        .auth-links a:hover { color: #764ba2; text-decoration: underline; }
        .brand-logo { position: absolute; top: 20px; left: 20px; z-index: 2; }
        .brand-logo a { color: white; text-decoration: none; font-weight: bold; font-size: 1.2rem; display: flex; align-items: center; }
        .brand-logo i { margin-right: 8px; }
        @media (max-width: 768px) {
            .auth-container { flex-direction: column; margin: 20px; min-height: auto; }
            .auth-left { padding: 30px 20px; min-height: 250px; }
            .auth-left h1 { font-size: 2rem; }
            .auth-right { padding: 30px 20px; }
        }
        .animate-fade-in { animation: fadeIn 1s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
<style>
.theme-toggle-auth{position:fixed;top:16px;right:16px;z-index:50;width:40px;height:40px;border-radius:12px;border:1px solid rgba(0,0,0,.1);background:#fff;color:#334155;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.08)}
.dark .theme-toggle-auth{background:#1e293b;color:#e2e8f0;border-color:#475569}
.dark body{background:linear-gradient(135deg,#0f172a 0%,#312e81 100%) !important;color:#e2e8f0}
.dark .auth-container,.dark .card,.dark .register-card,.dark .login-card{background:#1e293b !important;color:#e2e8f0}
.dark .auth-right,.dark .auth-left-form,.dark .form-section{background:#1e293b !important}
.dark h1,.dark h2,.dark h3,.dark h4,.dark label,.dark .form-label,.dark .checkbox-label,.dark .auth-header h2{color:#e2e8f0 !important}
.dark p,.dark .auth-header p,.dark .form-text,.dark .text-muted{color:#94a3b8 !important}
.dark input,.dark select,.dark textarea,.dark .form-input,.dark .form-control,.dark .form-select{background:#0f172a !important;border-color:#475569 !important;color:#e2e8f0 !important}
.dark a{color:#93c5fd}
.dark .auth-links a{color:#93c5fd !important}
</style>
</head>
<body>
    <button type="button" class="theme-toggle-auth" onclick="(function(){var d=document.documentElement.classList.toggle('dark');try{localStorage.setItem('theme',d?'dark':'light')}catch(e){}})()" aria-label="Toggle theme"><i class="fas fa-moon"></i><i class="fas fa-sun"></i></button>
    <style>.dark .theme-toggle-auth .fa-moon{display:none!important}.dark .theme-toggle-auth .fa-sun{display:inline!important}.theme-toggle-auth .fa-sun{display:none}.theme-toggle-auth-btn{}</style>
    <div class="brand-logo">
        <a href="{{ route('welcome') }}"><i class="fas fa-graduation-cap"></i> Unish </a>
    </div>

    <div class="auth-container animate-fade-in">
        <!-- Left Panel -->
        <div class="auth-left">
            <h1>Create Your Account</h1>
            <p>Join Read-y School Portal today and start managing your learning journey, teaching resources, or school operations seamlessly.</p>
        </div>

        <!-- Right Panel - Registration Form -->
        <div class="auth-right">
            <div class="auth-header">
                <h2>Register</h2>
                <p>Fill out the details to create your account</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}" type="text" name="name" :value="old('name')" required autofocus placeholder="Enter your full name">
                    <x-input-error :messages="$errors->get('name')" class="error-message" />
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}" type="email" name="email" :value="old('email')" required placeholder="Enter your email">
                    <x-input-error :messages="$errors->get('email')" class="error-message" />
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}" type="password" name="password" required placeholder="Enter your password">
                    <x-input-error :messages="$errors->get('password')" class="error-message" />
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" class="form-input {{ $errors->has('password_confirmation') ? 'error' : '' }}" type="password" name="password_confirmation" required placeholder="Re-enter your password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="error-message" />
                </div>

                <button type="submit" class="btn-primary-custom">Register</button>

                <div class="auth-links">
                    <span>Already have an account? </span><a href="{{ route('login') }}">Sign in here</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
