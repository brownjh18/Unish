<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Unish</title>

    <!-- Fonts & Icons -->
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
            max-width: 1300px;
            min-height: 700px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            padding: 40px;
            color: white;
            position: relative;
        }

        .auth-left::before {
            content: '';
            position: absolute; top:0; left:0; right:0; bottom:0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="pattern" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23pattern)"/></svg>');
            pointer-events: none;
        }

        .auth-left h1 {
            font-size: 2.5rem; font-weight: bold; margin-bottom: 20px; text-align: center; position: relative; z-index: 1;
        }

        .auth-left p {
            font-size: 1.1rem; text-align: center; opacity: 0.9; line-height: 1.6; position: relative; z-index: 1;
        }

        .auth-right {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-header { text-align: center; margin-bottom: 30px; }
        .auth-header h2 { font-size: 2rem; font-weight: bold; color: #333; margin-bottom: 10px; }
        .auth-header p { color: #666; font-size: 0.95rem; }

        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; color: #333; margin-bottom: 8px; font-size: 0.9rem; }
        .form-input, select { width: 100%; padding: 12px 16px; border: 2px solid #e1e5e9; border-radius: 12px; font-size: 1rem; transition: all 0.3s ease; background: #f8f9fa; }
        .form-input:focus, select:focus { outline: none; border-color: #667eea; background: white; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); }
        .form-input.error { border-color: #e74c3c; }
        .error-message { color: #e74c3c; font-size: 0.85rem; margin-top: 5px; }

        .btn-primary-custom {
            width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; border: none; border-radius: 12px; font-size: 1rem; font-weight: 600; cursor: pointer;
            transition: all 0.3s ease; text-align: center;
        }

        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3); }

        .brand-logo { position: absolute; top: 50px; left: 150px; z-index: 2; }
        .brand-logo a { color: white; text-decoration: none; font-weight: bold; font-size: 3.2rem; display: flex; align-items: center; }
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
</head>
<body>
    <!-- Brand Logo -->
    <div class="brand-logo" >
        <a href="{{ route('welcome') }}"><i class="fas fa-graduation-cap"></i> Unish </a>
    </div>

    <div class="auth-container animate-fade-in">
        <!-- Left Side -->
        <div class="auth-left">
            <h1>Register Your School</h1>
            <p>Set up your school account and start managing students, teachers, courses, and resources efficiently.</p>
        </div>

        <!-- Right Side - Registration Form -->
        <div class="auth-right">
            <div class="auth-header">
                <h2>School Registration</h2>
                <p>Fill out the details below to create your account</p>
            </div>

            <form method="POST" action="{{ route('school.register') }}">
                @csrf

                <!-- School Information -->
                <div class="form-group">
                    <label class="form-label" for="school_name">School Name</label>
                    <input id="school_name" class="form-input {{ $errors->has('school_name') ? 'error' : '' }}" type="text" name="school_name" value="{{ old('school_name') }}" required autofocus>
                    @error('school_name') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="school_address">School Address</label>
                    <input id="school_address" class="form-input {{ $errors->has('school_address') ? 'error' : '' }}" type="text" name="school_address" value="{{ old('school_address') }}" required>
                    @error('school_address') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="school_phone">School Phone</label>
                    <input id="school_phone" class="form-input {{ $errors->has('school_phone') ? 'error' : '' }}" type="tel" name="school_phone" value="{{ old('school_phone') }}" required>
                    @error('school_phone') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="school_email">School Email</label>
                    <input id="school_email" class="form-input {{ $errors->has('school_email') ? 'error' : '' }}" type="email" name="school_email" value="{{ old('school_email') }}" required>
                    @error('school_email') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="school_website">School Website (Optional)</label>
                    <input id="school_website" class="form-input {{ $errors->has('school_website') ? 'error' : '' }}" type="url" name="school_website" value="{{ old('school_website') }}">
                    @error('school_website') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <!-- Administrator Information -->
                <div class="form-group">
                    <label class="form-label" for="admin_first_name">Administrator First Name</label>
                    <input id="admin_first_name" class="form-input {{ $errors->has('admin_first_name') ? 'error' : '' }}" type="text" name="admin_first_name" value="{{ old('admin_first_name') }}" required>
                    @error('admin_first_name') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin_last_name">Administrator Last Name</label>
                    <input id="admin_last_name" class="form-input {{ $errors->has('admin_last_name') ? 'error' : '' }}" type="text" name="admin_last_name" value="{{ old('admin_last_name') }}" required>
                    @error('admin_last_name') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin_phone">Administrator Phone</label>
                    <input id="admin_phone" class="form-input {{ $errors->has('admin_phone') ? 'error' : '' }}" type="tel" name="admin_phone" value="{{ old('admin_phone') }}" required>
                    @error('admin_phone') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin_gender">Gender</label>
                    <select id="admin_gender" name="admin_gender" class="form-input" required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('admin_gender')=='male'?'selected':'' }}>Male</option>
                        <option value="female" {{ old('admin_gender')=='female'?'selected':'' }}>Female</option>
                        <option value="other" {{ old('admin_gender')=='other'?'selected':'' }}>Other</option>
                    </select>
                    @error('admin_gender') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin_address">Address</label>
                    <input id="admin_address" class="form-input {{ $errors->has('admin_address') ? 'error' : '' }}" type="text" name="admin_address" value="{{ old('admin_address') }}" required>
                    @error('admin_address') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <!-- Account Security -->
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}" type="password" name="password" required>
                    @error('password') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required>
                    @error('password_confirmation') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn-primary-custom mt-4">Register School</button>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 underline">Already registered?</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
