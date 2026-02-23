<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Record - {{ $patient->name }}</title>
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
        .container { max-width: 1500px; margin: 0 auto; padding: 50px 30px; }
        .patient-header {
            background: linear-gradient(135deg, white 0%, #f9fafb 100%);
            padding: 50px;
            border-radius: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 32px;
        }
        .patient-avatar-large {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 72px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        .patient-header-info h1 {
            color: #2d3748;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .patient-header-info p {
            color: #718096;
            font-size: 22px;
            display: flex;
            gap: 30px;
        }
        .alert {
            padding: 24px 30px;
            border-radius: 18px;
            margin-bottom: 30px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 14px;
            animation: slideDown 0.4s ease-out;
            font-size: 20px;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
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
            padding-bottom: 28px;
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
        .btn-group { display: flex; gap: 12px; }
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
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-danger {
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            color: white;
            box-shadow: 0 6px 15px rgba(245, 87, 108, 0.3);
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 87, 108, 0.4);
        }
        .record-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
        }
        .info-box {
            background: linear-gradient(135deg, #f9fafb 0%, white 100%);
            padding: 30px;
            border-radius: 18px;
            border-left: 5px solid #667eea;
        }
        .info-box-label {
            color: #667eea;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }
        .info-box-value {
            color: #2d3748;
            font-size: 22px;
            font-weight: 600;
        }
        .condition-card {
            background: linear-gradient(to right, #ffffff 0%, #f9fafb 100%);
            padding: 42px;
            border-radius: 22px;
            margin-bottom: 28px;
            border-left: 6px solid #667eea;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        .condition-card:hover {
            transform: translateX(8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .condition-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 24px;
        }
        .condition-title {
            font-size: 32px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
        }
        .condition-doctor {
            color: #667eea;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .condition-date {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 26px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: 600;
        }
        .condition-content {
            color: #4a5568;
            line-height: 1.8;
            font-size: 19px;
        }
        .condition-content p {
            margin-bottom: 14px;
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
        .empty-state-icon {
            font-size: 100px;
            margin-bottom: 25px;
            opacity: 0.5;
        }
        .empty-state h3 {
            color: #4a5568;
            font-size: 28px;
            margin-bottom: 12px;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .modal-content {
            background: white;
            margin: 3% auto;
            padding: 50px;
            border-radius: 30px;
            width: 90%;
            max-width: 850px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.4);
            animation: slideUp 0.4s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
        }
        .modal-header h2 {
            color: #2d3748;
            font-size: 36px;
            font-weight: 700;
        }
        .close {
            font-size: 40px;
            color: #a0aec0;
            cursor: pointer;
            transition: all 0.3s;
            line-height: 1;
        }
        .close:hover {
            color: #667eea;
            transform: rotate(90deg);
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
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 20px 22px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 19px;
            transition: all 0.3s;
            font-family: inherit;
        }
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 5px rgba(102, 126, 234, 0.1);
        }
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
        }
        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 20px 30px;
            background: linear-gradient(135deg, #f9fafb 0%, white 100%);
            border: 2px dashed #cbd5e0;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            color: #4a5568;
            font-size: 19px;
        }
        .file-input-label:hover {
            border-color: #667eea;
            background: linear-gradient(135deg, #edf2f7 0%, white 100%);
        }
        input[type="file"] {
            display: none;
        }
        .file-preview {
            margin-top: 15px;
            padding: 15px;
            background: #f9fafb;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .file-preview-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 15px;
            background: white;
            border-radius: 8px;
            margin-bottom: 8px;
            border: 1px solid #e2e8f0;
        }
        .file-preview-item:last-child {
            margin-bottom: 0;
        }
        .file-name {
            font-weight: 500;
            color: #4a5568;
        }
        .file-remove {
            color: #e53e3e;
            cursor: pointer;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .file-remove:hover {
            background: #fed7d7;
        }
        
     
        .attachments-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px solid #f0f0f0;
        }
        .attachments-title {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .attachments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }
        .attachment-item {
            background: linear-gradient(135deg, #f9fafb 0%, white 100%);
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .attachment-item:hover {
            transform: translateY(-5px);
            border-color: #667eea;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }
        .attachment-icon {
            font-size: 40px;
            margin-bottom: 10px;
            color: #667eea;
        }
        .attachment-name {
            font-weight: 600;
            color: #4a5568;
            font-size: 16px;
            word-break: break-word;
        }
        .attachment-size {
            color: #a0aec0;
            font-size: 14px;
            margin-top: 5px;
        }
        
       
        .file-viewer-modal {
            z-index: 2000;
        }
        .file-viewer-content {
            max-width: 90%;
            max-height: 90vh;
            margin: 2% auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.5);
        }
        .file-viewer-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
            background: #f9fafb;
            border-bottom: 2px solid #e2e8f0;
        }
        .file-viewer-title {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
        }
        .file-viewer-body {
            padding: 30px;
            text-align: center;
            max-height: calc(90vh - 100px);
            overflow: auto;
        }
        .file-viewer-image {
            max-width: 100%;
            max-height: 70vh;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .file-viewer-pdf {
            width: 100%;
            height: 70vh;
            border: none;
            border-radius: 10px;
        }
        .file-download-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        .file-download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        @media (max-width: 768px) {
            .patient-header {
                flex-direction: column;
                text-align: center;
            }
            .record-info {
                grid-template-columns: 1fr;
            }
            .navbar-brand { font-size: 26px; }
            .patient-header-info h1 { font-size: 32px; }
            .attachments-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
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
        <div class="patient-header">
            <div class="patient-avatar-large">👤</div>
            <div class="patient-header-info">
                <h1>{{ $patient->name }}</h1>
                <p>
                    <span>👤 {{ $patient->username }}</span>
                    <span>📧 {{ $patient->email }}</span>
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <span>✓</span> {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">
                <span>⚠️</span>
                <div>
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            </div>
        @endif

        @if (!$patientRecord)
            <div class="section-card">
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <h3>No Medical Record Yet</h3>
                    <p style="margin-bottom: 30px; font-size: 20px;">Create the initial patient record to get started</p>
                    <button class="btn btn-primary" onclick="openModal('createRecordModal')">
                        <span>➕</span> Create Medical Record
                    </button>
                </div>
            </div>
        @else
            <div class="section-card">
                <div class="section-header">
                    <h2><span>📋</span> Primary Medical Record</h2>
                    <div class="btn-group">
                        <button class="btn btn-primary" onclick="openModal('editRecordModal')">
                            <span>✏️</span> Edit
                        </button>
                        <button class="btn btn-danger" onclick="if(confirm('Are you sure?')) document.getElementById('deleteRecordForm').submit()">
                            <span>🗑️</span> Delete
                        </button>
                    </div>
                </div>
                <form id="deleteRecordForm" action="{{ route('doctor.patient-records.destroy', $patientRecord->id) }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
                <div class="record-info">
                    <div class="info-box">
                        <div class="info-box-label">📅 Date</div>
                        <div class="info-box-value">{{ $patientRecord->date->format('Y-m-d') }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-box-label">⚕️ Doctor</div>
                        <div class="info-box-value">Dr. {{ $patientRecord->doctor->name }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-box-label">🏥 Disease Condition</div>
                        <div class="info-box-value">{{ $patientRecord->disease_condition }}</div>
                    </div>
                    @if($patientRecord->medications)
                    <div class="info-box">
                        <div class="info-box-label">💊 Medications</div>
                        <div class="info-box-value">{{ $patientRecord->medications }}</div>
                    </div>
                    @endif
                </div>
                @if($patientRecord->description)
                <div style="margin-top: 25px;">
                    <div class="info-box">
                        <div class="info-box-label">📝 Description</div>
                        <div class="info-box-value">{{ $patientRecord->description }}</div>
                    </div>
                </div>
                @endif
                
             
                @php
                    // محاولة فك تشفير attachments إذا كانت JSON string
                    $recordAttachments = [];
                    if (!empty($patientRecord->attachments)) {
                        if (is_string($patientRecord->attachments)) {
                            $recordAttachments = json_decode($patientRecord->attachments, true) ?? [];
                        } elseif (is_array($patientRecord->attachments)) {
                            $recordAttachments = $patientRecord->attachments;
                        }
                    }
                @endphp
                
                @if(!empty($recordAttachments) && count($recordAttachments) > 0)
                <div class="attachments-section">
                    <div class="attachments-title">
                        <span>📎</span> Attached Files
                    </div>
                    <div class="attachments-grid">
                        @foreach($recordAttachments as $index => $attachment)
                        <div class="attachment-item" onclick="viewFile('{{ $attachment['file_path'] ?? $attachment['path'] ?? '' }}', '{{ $attachment['file_name'] ?? $attachment['name'] ?? 'File' }}', '{{ $attachment['mime_type'] ?? $attachment['type'] ?? 'application/octet-stream' }}', {{ $patientRecord->id }}, null, {{ $index }})">
                            <div class="attachment-icon">
                                @php
                                    $mimeType = $attachment['mime_type'] ?? $attachment['type'] ?? 'application/octet-stream';
                                    $fileName = $attachment['file_name'] ?? $attachment['name'] ?? 'File';
                                @endphp
                                @if(str_contains($mimeType, 'image'))
                                🖼️
                                @elseif(str_contains($mimeType, 'pdf'))
                                📄
                                @else
                                📁
                                @endif
                            </div>
                            <div class="attachment-name">{{ $fileName }}</div>
                            <div class="attachment-size">{{ $attachment['file_size'] ?? $attachment['size'] ?? '' }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div class="section-card">
                <div class="section-header">
                    <h2><span>🏥</span> Disease Conditions</h2>
                    <button class="btn btn-primary" onclick="openModal('createConditionModal')">
                        <span>➕</span> Add Condition
                    </button>
                </div>
                @forelse ($patientRecord->diseaseConditions as $condition)
                    <div class="condition-card">
                        <div class="condition-header">
                            <div>
                                <div class="condition-title">{{ $condition->disease_name }}</div>
                                <div class="condition-doctor">⚕️ Dr. {{ $condition->doctor->name }}</div>
                            </div>
                            <div class="condition-date">📅 {{ $condition->date->format('Y-m-d') }}</div>
                        </div>
                        <div class="condition-content">
                            <p><strong>📋 Description:</strong> {{ $condition->description }}</p>
                            @if($condition->medications)
                                <p><strong>💊 Medications:</strong> {{ $condition->medications }}</p>
                            @endif
                        </div>
                        
                      
                        @php
                            // محاولة فك تشفير attachments إذا كانت JSON string
                            $conditionAttachments = [];
                            if (!empty($condition->attachments)) {
                                if (is_string($condition->attachments)) {
                                    $conditionAttachments = json_decode($condition->attachments, true) ?? [];
                                } elseif (is_array($condition->attachments)) {
                                    $conditionAttachments = $condition->attachments;
                                }
                            }
                        @endphp
                        
                        @if(!empty($conditionAttachments) && count($conditionAttachments) > 0)
                        <div class="attachments-section">
                            <div class="attachments-title">
                                <span>📎</span> Attached Files
                            </div>
                            <div class="attachments-grid">
                                @foreach($conditionAttachments as $index => $attachment)
                                <div class="attachment-item" onclick="viewFile('{{ $attachment['file_path'] ?? $attachment['path'] ?? '' }}', '{{ $attachment['file_name'] ?? $attachment['name'] ?? 'File' }}', '{{ $attachment['mime_type'] ?? $attachment['type'] ?? 'application/octet-stream' }}', null, {{ $condition->id }}, {{ $index }})">
                                    <div class="attachment-icon">
                                        @php
                                            $mimeType = $attachment['mime_type'] ?? $attachment['type'] ?? 'application/octet-stream';
                                            $fileName = $attachment['file_name'] ?? $attachment['name'] ?? 'File';
                                        @endphp
                                        @if(str_contains($mimeType, 'image'))
                                        🖼️
                                        @elseif(str_contains($mimeType, 'pdf'))
                                        📄
                                        @else
                                        📁
                                        @endif
                                    </div>
                                    <div class="attachment-name">{{ $fileName }}</div>
                                    <div class="attachment-size">{{ $attachment['file_size'] ?? $attachment['size'] ?? '' }}</div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        @if($condition->doctor_id == auth()->id())
                            <div class="btn-group" style="margin-top:20px;">
                                <button class="btn btn-primary" style="font-size:16px;padding:12px 20px;" onclick="openEditConditionModal({{ $condition->id }}, '{{ $condition->disease_name }}', '{{ $condition->date->format('Y-m-d') }}', `{{ $condition->description }}`, `{{ $condition->medications }}`)">Edit</button>
                                <button class="btn btn-danger" style="font-size:16px;padding:12px 20px;" onclick="if(confirm('Are you sure?')) document.getElementById('deleteCondition{{$condition->id}}').submit()">Delete</button>
                            </div>
                            <form id="deleteCondition{{$condition->id}}" action="{{ route('doctor.disease-conditions.destroy', $condition->id) }}" method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-state-icon">🏥</div>
                        <h3>No Disease Conditions Recorded</h3>
                        <p style="font-size: 20px;">Add disease conditions to track patient health</p>
                    </div>
                @endforelse
            </div>
        @endif
    </div>

    <!-- Edit Record Modal -->
    @if($patientRecord)
    <div id="editRecordModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Medical Record</h2>
                <span class="close" onclick="closeModal('editRecordModal')">&times;</span>
            </div>
            <form action="{{ route('doctor.patient-records.update', $patientRecord->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>📅 Date</label>
                    <input type="date" name="date" value="{{ $patientRecord->date->format('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>🏥 Disease Condition</label>
                    <textarea name="disease_condition" required>{{ $patientRecord->disease_condition }}</textarea>
                </div>
                <div class="form-group">
                    <label>💊 Medications (Optional)</label>
                    <textarea name="medications">{{ $patientRecord->medications }}</textarea>
                </div>
                <div class="form-group">
                    <label>📝 Description (Optional)</label>
                    <textarea name="description">{{ $patientRecord->description }}</textarea>
                </div>
                <div class="form-group">
                    <label>📎 Attachments (Optional)</label>
                    <div class="file-input-wrapper">
                        <label for="editAttachments" class="file-input-label">
                            <span>📁</span> Choose New Files
                        </label>
                        <input type="file" id="editAttachments" name="attachments[]" multiple onchange="previewFiles(this, 'editFilePreview')">
                    </div>
                    <div id="editFilePreview" class="file-preview"></div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;padding:20px;font-size:20px;">
                    <span>💾</span> Update Record
                </button>
            </form>
        </div>
    </div>
    @endif

    <!-- Create Record Modal -->
    <div id="createRecordModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create Medical Record</h2>
                <span class="close" onclick="closeModal('createRecordModal')">&times;</span>
            </div>
            <form action="{{ route('doctor.patient-records.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                <div class="form-group">
                    <label>📅 Date</label>
                    <input type="date" name="date" required>
                </div>
                <div class="form-group">
                    <label>🏥 Disease Condition</label>
                    <textarea name="disease_condition" required placeholder="Describe the disease condition..."></textarea>
                </div>
                <div class="form-group">
                    <label>💊 Medications (Optional)</label>
                    <textarea name="medications" placeholder="List medications..."></textarea>
                </div>
                <div class="form-group">
                    <label>📝 Description (Optional)</label>
                    <textarea name="description" placeholder="Additional notes..."></textarea>
                </div>
                <div class="form-group">
                    <label>📎 Attachments (Optional)</label>
                    <div class="file-input-wrapper">
                        <label for="attachments" class="file-input-label">
                            <span>📁</span> Choose Files
                        </label>
                        <input type="file" id="attachments" name="attachments[]" multiple onchange="previewFiles(this, 'createFilePreview')">
                    </div>
                    <div id="createFilePreview" class="file-preview"></div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;padding:20px;font-size:20px;">
                    <span>💾</span> Save Record
                </button>
            </form>
        </div>
    </div>

    <!-- Create Condition Modal -->
    @if($patientRecord)
    <div id="createConditionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Disease Condition</h2>
                <span class="close" onclick="closeModal('createConditionModal')">&times;</span>
            </div>
            <form action="{{ route('doctor.disease-conditions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="patient_record_id" value="{{ $patientRecord->id }}">
                <div class="form-group">
                    <label>🏥 Condition Name</label>
                    <input type="text" name="disease_name" required placeholder="e.g., Hypertension">
                </div>
                <div class="form-group">
                    <label>📅 Date</label>
                    <input type="date" name="date" required>
                </div>
                <div class="form-group">
                    <label>📋 Description</label>
                    <textarea name="description" required placeholder="Describe the condition..."></textarea>
                </div>
                <div class="form-group">
                    <label>💊 Medications (Optional)</label>
                    <textarea name="medications" placeholder="List medications..."></textarea>
                </div>
                <div class="form-group">
                    <label>📎 Attachments (Optional)</label>
                    <div class="file-input-wrapper">
                        <label for="conditionAttachments" class="file-input-label">
                            <span>📁</span> Choose Files
                        </label>
                        <input type="file" id="conditionAttachments" name="attachments[]" multiple onchange="previewFiles(this, 'conditionFilePreview')">
                    </div>
                    <div id="conditionFilePreview" class="file-preview"></div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;padding:20px;font-size:20px;">
                    <span>💾</span> Save Condition
                </button>
            </form>
        </div>
    </div>
    @endif

    <!-- Edit Condition Modal -->
    @if($patientRecord)
    <div id="editConditionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Disease Condition</h2>
                <span class="close" onclick="closeModal('editConditionModal')">&times;</span>
            </div>
            <form id="editConditionForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="patient_record_id" value="{{ $patientRecord->id }}">
                <div class="form-group">
                    <label>🏥 Condition Name</label>
                    <input type="text" id="editDiseaseName" name="disease_name" required placeholder="e.g., Hypertension">
                </div>
                <div class="form-group">
                    <label>📅 Date</label>
                    <input type="date" id="editDate" name="date" required>
                </div>
                <div class="form-group">
                    <label>📋 Description</label>
                    <textarea id="editDescription" name="description" required placeholder="Describe the condition..."></textarea>
                </div>
                <div class="form-group">
                    <label>💊 Medications (Optional)</label>
                    <textarea id="editMedications" name="medications" placeholder="List medications..."></textarea>
                </div>
                <div class="form-group">
                    <label>📎 Attachments (Optional)</label>
                    <div class="file-input-wrapper">
                        <label for="editConditionAttachments" class="file-input-label">
                            <span>📁</span> Choose New Files
                        </label>
                        <input type="file" id="editConditionAttachments" name="attachments[]" multiple onchange="previewFiles(this, 'editConditionFilePreview')">
                    </div>
                    <div id="editConditionFilePreview" class="file-preview"></div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;padding:20px;font-size:20px;">
                    <span>💾</span> Update Condition
                </button>
            </form>
        </div>
    </div>
    @endif

    
    <div id="fileViewerModal" class="modal file-viewer-modal">
        <div class="file-viewer-content">
            <div class="file-viewer-header">
                <div class="file-viewer-title" id="fileViewerTitle">File Viewer</div>
                <span class="close" onclick="closeModal('fileViewerModal')">&times;</span>
            </div>
            <div class="file-viewer-body" id="fileViewerBody">
           
            </div>
        </div>
    </div>

    <script>
        function openModal(id) { 
            document.getElementById(id).style.display = 'block'; 
        }
        
        function closeModal(id) { 
            document.getElementById(id).style.display = 'none'; 
        }
        
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

      
        function previewFiles(input, previewId) {
            const preview = document.getElementById(previewId);
            preview.innerHTML = '';
            
            if (input.files && input.files.length > 0) {
                for (let i = 0; i < input.files.length; i++) {
                    const file = input.files[i];
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-preview-item';
                    fileItem.innerHTML = `
                        <span class="file-name">${file.name}</span>
                        <span class="file-remove" onclick="removeFile(this, '${input.id}')">✕</span>
                    `;
                    preview.appendChild(fileItem);
                }
            }
        }


        function removeFile(element, inputId) {
            const fileItem = element.parentElement;
            fileItem.remove();
            
          
            const input = document.getElementById(inputId);
            const files = Array.from(input.files);
            const fileIndex = Array.from(fileItem.parentElement.children).indexOf(fileItem);
            
            files.splice(fileIndex, 1);
            
            
            const dt = new DataTransfer();
            files.forEach(file => dt.items.add(file));
            input.files = dt.files;
        }

      
        function openEditConditionModal(conditionId, diseaseName, date, description, medications) {
        
            document.getElementById('editDiseaseName').value = diseaseName;
            document.getElementById('editDate').value = date;
            document.getElementById('editDescription').value = description;
            document.getElementById('editMedications').value = medications;
            
    
            document.getElementById('editConditionForm').action = `/doctor/disease-conditions/${conditionId}`;
            
          
            openModal('editConditionModal');
        }

  
        function viewFile(filePath, fileName, mimeType, recordId = null, conditionId = null, attachmentIndex = 0) {
            const fileViewerBody = document.getElementById('fileViewerBody');
            const fileViewerTitle = document.getElementById('fileViewerTitle');
            
            fileViewerTitle.textContent = fileName;
            fileViewerBody.innerHTML = '';
            
           
            let downloadUrl = '';
            if (recordId) {
                downloadUrl = `/doctor/patient-records/${recordId}/download/${attachmentIndex}`;
            } else if (conditionId) {
                downloadUrl = `/doctor/disease-conditions/${conditionId}/download/${attachmentIndex}`;
            }
            
            if (mimeType.includes('image')) {
            
                const img = document.createElement('img');
                img.src = `/storage/${filePath}`;
                img.alt = fileName;
                img.className = 'file-viewer-image';
                fileViewerBody.appendChild(img);
                
               
                if (downloadUrl) {
                    const downloadBtn = document.createElement('a');
                    downloadBtn.href = downloadUrl;
                    downloadBtn.className = 'file-download-btn';
                    downloadBtn.innerHTML = '<span>⬇️</span> Download Image';
                    downloadBtn.style.marginTop = '20px';
                    downloadBtn.style.display = 'inline-block';
                    fileViewerBody.appendChild(downloadBtn);
                }
            } else if (mimeType.includes('pdf')) {
             
                const iframe = document.createElement('iframe');
                iframe.src = `/storage/${filePath}`;
                iframe.className = 'file-viewer-pdf';
                fileViewerBody.appendChild(iframe);
                
         
                if (downloadUrl) {
                    const downloadBtn = document.createElement('a');
                    downloadBtn.href = downloadUrl;
                    downloadBtn.className = 'file-download-btn';
                    downloadBtn.innerHTML = '<span>⬇️</span> Download PDF';
                    downloadBtn.style.marginTop = '20px';
                    downloadBtn.style.display = 'inline-block';
                    fileViewerBody.appendChild(downloadBtn);
                }
            } else {
              
                fileViewerBody.innerHTML = `
                    <div style="padding: 40px;">
                        <div style="font-size: 80px; margin-bottom: 20px;">📁</div>
                        <h3 style="color: #4a5568; margin-bottom: 20px;">${fileName}</h3>
                        <p style="color: #718096; margin-bottom: 30px;">This file type cannot be previewed directly.</p>
                        ${downloadUrl ? `
                        <a href="${downloadUrl}" class="file-download-btn">
                            <span>⬇️</span> Download File
                        </a>
                        ` : ''}
                    </div>
                `;
            }
            
            openModal('fileViewerModal');
        }

   
        document.addEventListener('DOMContentLoaded', function() {
         
            const fileInputs = document.querySelectorAll('input[type="file"]');
            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const label = this.previousElementSibling;
                    if (this.files.length > 0) {
                        label.innerHTML = `<span>📁</span> ${this.files.length} file(s) selected`;
                    } else {
                        label.innerHTML = `<span>📁</span> Choose Files`;
                    }
                });
            });
        });
    </script>
</body>
</html>