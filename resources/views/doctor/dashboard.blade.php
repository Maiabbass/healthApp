<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Medical Records</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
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

        .navbar-brand {
            font-size: 36px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 16px;
            letter-spacing: -0.5px;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 30px;
            backdrop-filter: blur(10px);
            font-size: 18px;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.4);
            color: white;
            padding: 14px 30px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 50px 30px;
        }

        .welcome-section {
            background: linear-gradient(135deg, white 0%, #f9fafb 100%);
            padding: 50px;
            border-radius: 30px;
            margin-bottom: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.1);
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .welcome-section h1 {
            color: #2d3748;
            margin-bottom: 16px;
            font-size: 52px;
            font-weight: 700;
            position: relative;
        }

        .welcome-section p {
            color: #718096;
            font-size: 24px;
            position: relative;
        }

        .greeting-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 22px;
            border-radius: 25px;
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 30px;
            margin-bottom: 45px;
        }

        .stat-card {
            background: white;
            padding: 48px;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 32px;
            transition: all 0.3s;
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
        }

        .stat-icon {
            width: 100px;
            height: 100px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            flex-shrink: 0;
        }

        .stat-icon.blue { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        .stat-icon.pink { 
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 10px 25px rgba(240, 147, 251, 0.3);
        }
        .stat-icon.cyan { 
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            box-shadow: 0 10px 25px rgba(79, 172, 254, 0.3);
        }

        .stat-content h3 {
            color: #a0aec0;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-content .number {
            color: #2d3748;
            font-size: 58px;
            font-weight: 800;
            line-height: 1;
        }

        .action-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 70px 60px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.4);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .action-card::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -150px;
            right: -150px;
        }

        .action-card::after {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: -125px;
            left: -125px;
        }

        .action-card h2 {
            color: white;
            margin-bottom: 20px;
            font-size: 44px;
            font-weight: 700;
            position: relative;
        }

        .action-card p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 40px;
            font-size: 24px;
            position: relative;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            padding: 22px 50px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 18px;
            font-weight: 700;
            font-size: 22px;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 20px 30px;
            }

            .navbar-brand {
                font-size: 26px;
            }

            .user-info span {
                display: none;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .welcome-section h1 {
                font-size: 36px;
            }

            .welcome-section p {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span>🏥</span>
            Medical Records System
        </div>
        <div class="navbar-menu">
            <div class="user-info">
                <div class="user-avatar">⚕️</div>
                <span>Dr. {{ auth()->user()->name }}</span>
            </div>
            <a href="{{ route('doctor.profile') }}" style="background: rgba(255, 255, 255, 0.2); border: 2px solid rgba(255, 255, 255, 0.3); padding: 14px 30px; border-radius: 30px; color: white; text-decoration: none; font-size: 18px; font-weight: 600;">Profile</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Sign Out</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-section">
            <span class="greeting-badge">Doctor Dashboard</span>
            <h1>Welcome Back, Dr. {{ auth()->user()->name }} 👋</h1>
            <p>Here's an overview of your medical activity</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">👥</div>
                <div class="stat-content">
                    <h3>Total Patients</h3>
                    <div class="number">{{ $totalPatients }}</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon pink">📋</div>
                <div class="stat-content">
                    <h3>Patient Records</h3>
                    <div class="number">{{ $totalRecords }}</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon cyan">🏥</div>
                <div class="stat-content">
                    <h3>Disease Conditions</h3>
                    <div class="number">{{ $totalConditions }}</div>
                </div>
            </div>
        </div>

        <div class="action-card">
            <h2>Manage Your Patients</h2>
            <p>Search for patients and manage their medical records efficiently</p>
            <a href="{{ route('doctor.search-patients') }}" class="btn-primary">
                <span>🔍</span>
                Search Patients
            </a>
        </div>
    </div>
</body>
</html>