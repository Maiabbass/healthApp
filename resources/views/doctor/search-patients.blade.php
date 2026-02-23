<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Patients - Medical Records</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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
        }
        .navbar-menu { display: flex; align-items: center; gap: 25px; }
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
            backdrop-filter: blur(10px);
        }
        .navbar-menu a:hover, .navbar-menu button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        .container { max-width: 1400px; margin: 0 auto; padding: 50px 30px; }
        .page-header {
            background: linear-gradient(135deg, white 0%, #f9fafb 100%);
            padding: 50px;
            border-radius: 30px;
            margin-bottom: 45px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.1);
        }
        .page-header h1 {
            color: #2d3748;
            font-size: 52px;
            font-weight: 700;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .page-header p { color: #718096; font-size: 24px; }
        .search-section {
            background: white;
            padding: 45px;
            border-radius: 25px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }
        .search-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 20px;
            align-items: flex-end;
        }
        .form-group { flex: 1; }
        .form-group label {
            display: block;
            margin-bottom: 14px;
            color: #4a5568;
            font-weight: 600;
            font-size: 20px;
        }
        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            left: 22px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 26px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 22px 22px 22px 65px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 20px;
            transition: all 0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 5px rgba(102, 126, 234, 0.1);
        }
        .btn-search {
            padding: 22px 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 20px;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            height: fit-content;
        }
        .btn-search:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
        }
        .patients-container {
            background: white;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .patient-card {
            padding: 45px;
            border-bottom: 2px solid #f0f0f0;
            display: grid;
            grid-template-columns: auto 1fr auto;
            gap: 35px;
            align-items: center;
            transition: all 0.3s;
        }
        .patient-card:hover {
            background: linear-gradient(to right, #f9fafb 0%, white 100%);
            transform: translateX(5px);
        }
        .patient-card:last-child { border-bottom: none; }
        .patient-avatar {
            width: 95px;
            height: 95px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }
        .patient-info { flex: 1; }
        .patient-name {
            font-size: 28px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
        }
        .patient-details {
            color: #718096;
            font-size: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 28px;
        }
        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .view-btn {
            padding: 18px 38px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 600;
            font-size: 20px;
            transition: all 0.3s;
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }
        .view-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .empty-state {
            text-align: center;
            padding: 100px 30px;
            color: #a0aec0;
        }
        .empty-state .icon {
            font-size: 100px;
            margin-bottom: 30px;
            opacity: 0.5;
        }
        .empty-state h3 {
            color: #4a5568;
            font-size: 30px;
            margin-bottom: 12px;
        }
        .empty-state p { font-size: 20px; }

        .date-input-wrapper {
            position: relative;
        }
        .clear-filters {
            padding: 22px 30px;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
            color: #4a5568;
            border: none;
            border-radius: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 18px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .clear-filters:hover {
            background: linear-gradient(135deg, #cbd5e0 0%, #a0aec0 100%);
            transform: translateY(-2px);
        }
        
     
        input[type="date"] {
            transform: scale(1);
            transition: transform 0.2s ease;
        }
        
        input[type="date"]:focus {
            transform: scale(1.02);
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            padding: 5px;
            margin-right: 2px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }
        
        @media screen and (min-width: 768px) {
            input[type="date"]:focus::-webkit-datetime-edit {
                font-size: 18px;
            }
            
            input[type="date"]::-webkit-datetime-edit-fields-wrapper {
                background: transparent;
            }
            
            input[type="date"]::-webkit-datetime-edit-text {
                color: #4a5568;
                padding: 0 4px;
            }
            
            input[type="date"]::-webkit-datetime-edit-month-field,
            input[type="date"]::-webkit-datetime-edit-day-field,
            input[type="date"]::-webkit-datetime-edit-year-field {
                color: #4a5568;
            }
            
            input[type="date"]::-webkit-inner-spin-button {
                display: none;
            }
            
            input[type="date"]::-webkit-clear-button {
                font-size: 18px;
                margin-right: 5px;
            }
        }
        
        .date-picker-large {
            font-size: 18px !important;
            min-height: 50px;
        }
        
        @media (max-width: 1024px) {
            .search-form {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .patient-card {
                grid-template-columns: 1fr;
                text-align: center;
            }
            .patient-avatar { margin: 0 auto; }
            .navbar-brand { font-size: 26px; }
            .page-header h1 { font-size: 36px; }
        }

       
        .current-filters {
            background: linear-gradient(135deg, #edf2f7 0%, #e2e8f0 100%);
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        
        .filter-tag {
            background: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            color: #4a5568;
            border: 1px solid #cbd5e0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-tag .remove {
            color: #e53e3e;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span>🏥</span>
            Medical Records
        </div>
        <div class="navbar-menu">
            <a href="{{ route('doctor.dashboard') }}">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit">Sign Out</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1><span>🔍</span> Search Patients</h1>
            <p>Find and manage patient medical records</p>
        </div>

       
        @if(request('search') || request('date'))
        <div class="current-filters">
            <div class="filter-tags">
                <strong>Current Filters:</strong>
                @if(request('search'))
                <div class="filter-tag">
                    🔍 Name/Username/Email: "{{ request('search') }}"
                    <span class="remove" onclick="removeFilter('search')">✕</span>
                </div>
                @endif
                @if(request('date'))
                <div class="filter-tag">
                    📅 Date: {{ request('date') }}
                    <span class="remove" onclick="removeFilter('date')">✕</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <div class="search-section">
            <form method="GET" class="search-form" id="searchForm">
                <div class="form-group">
                    <label for="search">Search by Name, Username, or Email</label>
                    <div class="input-wrapper">
                        <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Type here...">
                        <span class="input-icon">🔍</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="date">Search by Specific Date</label>
                    <div class="date-input-wrapper">
                        <input type="date" id="date" name="date" value="{{ request('date') }}" 
                               class="form-control date-picker-large" placeholder="Select date">
                        <span class="input-icon">📅</span>
                    </div>
                </div>
                
                <div style="display: flex; gap: 15px; align-items: flex-end;">
                    <button type="submit" class="btn-search">Search</button>
                    @if(request('search') || request('date'))
                    <a href="{{ route('doctor.search-patients') }}" class="clear-filters">
                        Clear All
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="patients-container">
            @forelse($patients as $patient)
                <div class="patient-card">
                    <div class="patient-avatar">👤</div>
                    <div class="patient-info">
                        <div class="patient-name">{{ $patient->name }}</div>
                        <div class="patient-details">
                            <div class="detail-item">
                                <span>👤</span>
                                <span>{{ $patient->username }}</span>
                            </div>
                            <div class="detail-item">
                                <span>📧</span>
                                <span>{{ $patient->email }}</span>
                            </div>
                            @if($patient->created_at)
                            <div class="detail-item">
                                <span>📅</span>
                                <span>{{ $patient->created_at->format('M d, Y') }}</span>
                            </div>
                            @endif
                            @if($patient->patientRecords->first())
                            <div class="detail-item">
                                <span>🏥</span>
                                <span>Last Visit: {{ $patient->patientRecords->first()->date->format('M d, Y') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('doctor.patient-record', $patient->id) }}" class="view-btn">
                        View Record →
                    </a>
                </div>
            @empty
                <div class="empty-state">
                    <div class="icon">🔍</div>
                    <h3>No Results Found</h3>
                    <p>Try searching with different keywords or date</p>
                    @if(request('search') || request('date'))
                    <div style="margin-top: 20px;">
                        <a href="{{ route('doctor.search-patients') }}" class="clear-filters" style="display: inline-block;">
                            Clear Search Filters
                        </a>
                    </div>
                    @endif
                </div>
            @endforelse
        </div>

        @if($patients->hasPages())
            <div style="margin-top: 40px; text-align: center;">
                {{ $patients->links() }}
            </div>
        @endif
    </div>

    <script>
     
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('date');
            
            if (dateInput) {
                dateInput.addEventListener('focus', function() {
                    this.style.fontSize = '22px';
                    this.style.backgroundColor = '#f9fafb';
                });
                
                dateInput.addEventListener('blur', function() {
                    this.style.fontSize = '20px';
                    this.style.backgroundColor = 'white';
                });
            }

          
            function enhanceDatePicker() {
                const style = document.createElement('style');
                style.textContent = `
                    @media screen and (min-width: 768px) {
                        input[type="date"] {
                            font-size: 18px;
                        }
                    }
                `;
                document.head.appendChild(style);
            }
            
            enhanceDatePicker();
        });

     
        function removeFilter(filterName) {
            const url = new URL(window.location.href);
            url.searchParams.delete(filterName);
            window.location.href = url.toString();
        }

      
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            const search = document.getElementById('search').value;
            const date = document.getElementById('date').value;
            
            if (!search && !date) {
                e.preventDefault();
                alert('Please enter search criteria or select a date');
                return false;
            }
        });
    </script>
</body>
</html>