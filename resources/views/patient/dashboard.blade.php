<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Medical Records</title>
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
        .navbar-brand { font-size: 36px; font-weight: 700; display: flex; align-items: center; gap: 16px; }
        .navbar-menu { display: flex; align-items: center; gap: 25px; }
        .user-info {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 30px;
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
        }
        .logout-btn:hover { background: rgba(255, 255, 255, 0.3); }
        .container { max-width: 1500px; margin: 0 auto; padding: 50px 30px; }
        .header {
            background: linear-gradient(135deg, white 0%, #f9fafb 100%);
            padding: 50px;
            border-radius: 30px;
            margin-bottom: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.08) 0%, transparent 70%);
            border-radius: 50%;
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
        }
        .header h1 {
            color: #2d3748;
            font-size: 52px;
            font-weight: 700;
            margin-bottom: 14px;
            position: relative;
        }
        .header p {
            color: #718096;
            font-size: 24px;
            position: relative;
        }
        .search-section {
            background: white;
            padding: 45px;
            border-radius: 25px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }
        .search-section h2 {
            color: #2d3748;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 35px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .search-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
            margin-bottom: 25px;
        }
        .form-group label {
            display: block;
            margin-bottom: 12px;
            color: #4a5568;
            font-weight: 600;
            font-size: 18px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 18px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 18px;
            transition: all 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        .btn-group {
            display: flex;
            gap: 15px;
        }
        .btn {
            padding: 18px 38px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 19px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }
        .btn-secondary:hover {
            background: #cbd5e0;
        }
        .section-card {
            background: white;
            padding: 45px;
            border-radius: 25px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }
        .section-card h2 {
            color: #2d3748;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 35px;
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 22px;
            border-bottom: 2px solid #f0f0f0;
        }
        .record-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .info-card {
            background: linear-gradient(135deg, #f9fafb 0%, white 100%);
            padding: 32px;
            border-radius: 18px;
            border-left: 5px solid #667eea;
            transition: all 0.3s;
        }
        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }
        .info-label {
            color: #667eea;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .info-value {
            color: #2d3748;
            font-size: 23px;
            font-weight: 600;
        }
        .condition-card {
            background: linear-gradient(to right, #ffffff 0%, #f9fafb 100%);
            padding: 45px;
            border-radius: 22px;
            margin-bottom: 30px;
            border-left: 6px solid #667eea;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        .condition-card:hover {
            transform: translateX(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .condition-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 24px;
        }
        .condition-title {
            font-size: 34px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 14px;
        }
        .condition-doctor {
            color: #667eea;
            font-size: 21px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .condition-date {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 28px;
            border-radius: 25px;
            font-size: 19px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .condition-content {
            color: #4a5568;
            line-height: 1.9;
            font-size: 20px;
        }
        .condition-content p {
            margin-bottom: 18px;
        }
        .condition-content strong {
            color: #2d3748;
            font-weight: 700;
        }
        .empty-state {
            text-align: center;
            padding: 100px 50px;
            color: #a0aec0;
        }
        .empty-icon {
            font-size: 100px;
            margin-bottom: 25px;
            opacity: 0.5;
        }
        .empty-state h3 {
            color: #4a5568;
            font-size: 30px;
            margin-bottom: 14px;
        }
        .empty-state p {
            font-size: 21px;
        }
        .count-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 18px;
            font-size: 20px;
            font-weight: 700;
        }
        @media (max-width: 768px) {
            .navbar { padding: 20px 30px; }
            .navbar-brand { font-size: 26px; }
            .user-info span { display: none; }
            .search-grid { grid-template-columns: 1fr; }
            .btn-group { flex-direction: column; }
            .btn { width: 100%; }
            .header h1 { font-size: 36px; }
            .header p { font-size: 18px; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span>🏥</span>
            My Medical Records
        </div>
        <div class="navbar-menu">
            <div class="user-info">
                <div class="user-avatar">👤</div>
                <span>{{ auth()->user()->name }}</span>
            </div>
            <a href="{{ route('patient.profile') }}" style="background: rgba(255, 255, 255, 0.2); border: 2px solid rgba(255, 255, 255, 0.3); padding: 14px 30px; border-radius: 30px; color: white; text-decoration: none; font-size: 18px; font-weight: 600;">Profile</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">Sign Out</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <span class="greeting-badge">Patient Dashboard</span>
            <h1>Welcome, {{ auth()->user()->name }} 👋</h1>
            <p>View your complete medical history and condition records</p>
        </div>

        @if(!$patientRecord)
            <div class="section-card">
                <div class="empty-state">
                    <div class="empty-icon">📋</div>
                    <h3>No Medical Record Yet</h3>
                    <p>Your medical record will be created when you visit a doctor</p>
                </div>
            </div>
        @else
            <div class="section-card">
                <h2><span>📋</span> Primary Medical Record</h2>
                <div class="record-grid">
                    <div class="info-card">
                        <div class="info-label">📅 Date</div>
                        <div class="info-value">{{ $patientRecord->date->format('F d, Y') }}</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">⚕️ Doctor</div>
                        <div class="info-value">Dr. {{ $patientRecord->doctor->name }}</div>
                    </div>
                    <div class="info-card">
                        <div class="info-label">🏥 Disease Condition</div>
                        <div class="info-value">{{ $patientRecord->disease_condition }}</div>
                    </div>
                </div>
                @if($patientRecord->medications)
                    <div class="info-card" style="margin-bottom:18px;">
                        <div class="info-label">💊 Medications</div>
                        <div class="info-value">{{ $patientRecord->medications }}</div>
                    </div>
                @endif
                @if($patientRecord->description)
                    <div class="info-card">
                        <div class="info-label">📝 Description</div>
                        <div class="info-value">{{ $patientRecord->description }}</div>
                    </div>
                @endif
            </div>

            <div class="search-section">
                <h2><span>🔍</span> Filter & Search Conditions</h2>
                <form method="GET">
                    <div class="search-grid">
                        <div class="form-group">
                            <label>Search Keywords</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search...">
                        </div>
                        <div class="form-group">
                            <label>From Date</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}">
                        </div>
                        <div class="form-group">
                            <label>To Date</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}">
                        </div>
                        <div class="form-group">
                            <label>Doctor Name</label>
                            <input type="text" name="doctor" value="{{ request('doctor') }}" placeholder="Search by name">
                        </div>
                        <div class="form-group">
                            <label>Sort Order</label>
                            <select name="sort">
                                <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Newest First</option>
                                <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Oldest First</option>
                            </select>
                        </div>
                    </div>
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">🔍 Search</button>
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('patient.dashboard') }}'">🔄 Reset</button>
                    </div>
                </form>
            </div>

            <div class="section-card">
                <h2>
                    <span>🏥</span> Disease Conditions
                    <span class="count-badge">{{ $conditions->count() }}</span>
                </h2>
                @forelse($conditions as $condition)
                    <div class="condition-card">
                        <div class="condition-header">
                            <div>
                                <div class="condition-title">{{ $condition->disease_name }}</div>
                                <div class="condition-doctor">⚕️ Dr. {{ $condition->doctor->name }}</div>
                            </div>
                            <div class="condition-date">
                                <span>📅</span>
                                {{ $condition->date->format('M d, Y') }}
                            </div>
                        </div>
                        <div class="condition-content">
                            <p><strong>📋 Description:</strong> {{ $condition->description }}</p>
                            @if($condition->medications)
                                <p><strong>💊 Medications:</strong> {{ $condition->medications }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">🔍</div>
                        <h3>No Conditions Found</h3>
                        <p>No disease conditions have been recorded yet</p>
                    </div>
                @endforelse
            </div>
        @endif
    </div>

    <script>
        document.querySelectorAll('.search-grid input, .search-grid select').forEach(el => {
            el.addEventListener('keypress', function(e) {
                if(e.key === 'Enter') {
                    e.preventDefault();
                    this.closest('form').submit();
                }
            });
            el.addEventListener('change', function() {
                if(this.tagName === 'SELECT') {
                    this.closest('form').submit();
                }
            });
        });
    </script>
</body>
</html>