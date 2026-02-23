<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Doctor</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-size: 18px;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 28px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
        }
        .navbar-brand { font-size: 36px; font-weight: 700; }
        .navbar-menu { display: flex; gap: 20px; }
        .navbar-menu a, .navbar-menu button {
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .container { max-width: 1000px; margin: 0 auto; padding: 50px 30px; }
        
        .page-header {
            background: linear-gradient(135deg, white 0%, #f9fafb 100%);
            padding: 50px;
            border-radius: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }
        .page-header h1 {
            color: #2d3748;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .page-header p {
            color: #718096;
            font-size: 22px;
        }
        
        .form-card {
            background: white;
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        .form-card h2 {
            color: #2d3748;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        
        .form-group {
            margin-bottom: 32px;
        }
        .form-group label {
            display: block;
            margin-bottom: 14px;
            color: #4a5568;
            font-weight: 600;
            font-size: 20px;
        }
        .form-group input {
            width: 100%;
            padding: 20px 22px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 19px;
            transition: all 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 5px rgba(102, 126, 234, 0.1);
        }
        .form-group small {
            display: block;
            margin-top: 8px;
            color: #a0aec0;
            font-size: 16px;
        }
        
        .btn {
            padding: 20px 40px;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 20px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
            width: 100%;
            justify-content: center;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
            text-decoration: none;
            justify-content: center;
        }
        
        .alert {
            padding: 24px 30px;
            border-radius: 18px;
            margin-bottom: 30px;
            font-weight: 600;
            font-size: 20px;
        }
        .alert-success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #22543d;
            border: 2px solid #48bb78;
        }
        .alert-error {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            color: #742a2a;
            border: 2px solid #fc8181;
        }
        
        .divider {
            margin: 40px 0;
            border-top: 2px solid #f0f0f0;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">🏥 Medical Records</div>
        <div class="navbar-menu">
            <a href="{{ route('doctor.dashboard') }}">Dashboard</a>
            <a href="{{ route('doctor.profile') }}">Profile</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1><span>✏️</span> Edit Profile</h1>
            <p>Update your personal information and password</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    ⚠️ {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <!-- Personal Information Form -->
        <div class="form-card">
            <h2><span>👤</span> Personal Information</h2>
            <form action="{{ route('doctor.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username', auth()->user()->username) }}" required>
                    <small>Username must be unique</small>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <span>💾</span> Save Changes
                </button>
            </form>
        </div>

        <!-- Change Password Form -->
        <div class="form-card">
            <h2><span>🔒</span> Change Password</h2>
            <form action="{{ route('doctor.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" required>
                    <small>Minimum 8 characters</small>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <span>🔐</span> Update Password
                </button>
            </form>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ route('doctor.profile') }}" class="btn btn-secondary">
                ← Back to Profile
            </a>
        </div>
    </div>
</body>
</html>