<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Doctor</title>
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
            position: sticky;
            top: 0;
            z-index: 100;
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
        .navbar-menu a:hover, .navbar-menu button:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .container { max-width: 1200px; margin: 0 auto; padding: 50px 30px; }
        
        .profile-header {
            background: linear-gradient(135deg, white 0%, #f9fafb 100%);
            padding: 50px;
            border-radius: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 35px;
        }
        .profile-avatar {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 72px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        .profile-info h1 {
            color: #2d3748;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .profile-info p {
            color: #718096;
            font-size: 22px;
        }
        .profile-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .section-card {
            background: white;
            padding: 45px;
            border-radius: 25px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
        }
        .section-header h2 {
            color: #2d3748;
            font-size: 38px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        .info-item {
            background: linear-gradient(135deg, #f9fafb 0%, white 100%);
            padding: 30px;
            border-radius: 18px;
            border-left: 5px solid #667eea;
        }
        .info-label {
            color: #667eea;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        .info-value {
            color: #2d3748;
            font-size: 22px;
            font-weight: 600;
        }
        
        .btn {
            padding: 16px 32px;
            border: none;
            border-radius: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 19px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
            text-decoration: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .alert {
            padding: 24px 30px;
            border-radius: 18px;
            margin-bottom: 30px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 20px;
        }
        .alert-success {
            background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
            color: #22543d;
            border: 2px solid #48bb78;
        }
        
        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">🏥 Medical Records</div>
        <div class="navbar-menu">
            <a href="{{ route('doctor.dashboard') }}">Dashboard</a>
            <a href="{{ route('doctor.search-patients') }}">Patients</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Sign Out</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">
                <span>✓</span> {{ session('success') }}
            </div>
        @endif

        <div class="profile-header">
            <div class="profile-avatar">⚕️</div>
            <div class="profile-info">
                <h1>Dr. {{ auth()->user()->name }}</h1>
           
                <span class="profile-badge">Doctor Account</span>
            </div>
        </div>

        <div class="section-card">
            <div class="section-header">
                <h2><span>👤</span> Personal Information</h2>
                <a href="{{ route('doctor.profile.edit') }}" class="btn btn-primary">
                    <span>✏️</span> Edit Profile
                </a>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">👤 Full Name</div>
                    <div class="info-value">{{ auth()->user()->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">@ Username</div>
                    <div class="info-value">{{ auth()->user()->username }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">📧 Email Address</div>
                    <div class="info-value">{{ auth()->user()->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">🏥 Account Type</div>
                    <div class="info-value">Doctor</div>
                </div>
                <div class="info-item">
                    <div class="info-label">📅 Member Since</div>
                    <div class="info-value">{{ auth()->user()->created_at->format('F d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>