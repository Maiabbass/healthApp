<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientRecord;
use App\Models\DiseaseCondition;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PatientRecordController extends Controller
{
    
    public function searchPatients(Request $request)
    {
        $query = User::where('role', 'patient');

    
        if ($request->filled('search') && $request->filled('date')) {
           
            $search = $request->search;
            $date = $request->date;
            
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            })->whereHas('patientRecords', function($q) use ($date) {
                $q->whereDate('date', $date);
            });
        }
 
        elseif ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        elseif ($request->filled('date')) {
            $query->whereHas('patientRecords', function($q) use ($request) {
                $q->whereDate('date', $request->date);
            });
        }

        $patients = $query->paginate(10);

        return view('doctor.search-patients', compact('patients'));
    }

    public function show($patientId)
    {
        $patient = User::where('role', 'patient')->findOrFail($patientId);
        $patientRecord = PatientRecord::where('patient_id', $patientId)->first();

        return view('doctor.patient-record', compact('patient', 'patientRecord'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'disease_condition' => 'required|string',
            'medications' => 'nullable|string',
            'description' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:5120',
        ]);

   
        $existingRecord = PatientRecord::where('patient_id', $request->patient_id)->first();
        if ($existingRecord) {
            return back()->withErrors(['error' => 'There is already a medical history for this patient!']);
        }

       
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments', 'public');
                $attachments[] = [
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $this->formatFileSize($file->getSize()),
                    'mime_type' => $file->getMimeType(),
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }

        $patientRecord = PatientRecord::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => Auth::id(),
            'date' => $request->date,
            'disease_condition' => $request->disease_condition,
            'medications' => $request->medications,
            'description' => $request->description,
            'attachments' => $attachments,
        ]);

        return redirect()->route('doctor.patient-record', $request->patient_id)
                         ->with('success', 'The medical record has been successfully created!');
    }

    public function update(Request $request, $id)
    {
        $patientRecord = PatientRecord::findOrFail($id);

        
        if ($patientRecord->doctor_id !== Auth::id()) {
            return back()->withErrors(['error' => 'You cannot edit this record!']);
        }

        $request->validate([
            'date' => 'required|date',
            'disease_condition' => 'required|string',
            'medications' => 'nullable|string',
            'description' => 'nullable|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:5120',
        ]);

        $attachments = $patientRecord->attachments ?? [];
        
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('attachments', 'public');
                $attachments[] = [
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $this->formatFileSize($file->getSize()),
                    'mime_type' => $file->getMimeType(),
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }

        $patientRecord->update([
            'date' => $request->date,
            'disease_condition' => $request->disease_condition,
            'medications' => $request->medications,
            'description' => $request->description,
            'attachments' => $attachments,
        ]);

        return back()->with('success', 'The medical record has been successfully updated!');
    }

 
    public function destroy($id)
    {
        $patientRecord = PatientRecord::findOrFail($id);

      
        if ($patientRecord->doctor_id !== Auth::id()) {
            return back()->withErrors(['error' => 'You cannot delete this record!']);
        }

    
        $firstCondition = $patientRecord->diseaseConditions()->orderBy('date', 'asc')->first();
        
        if ($firstCondition) {
         
            $patientRecord->update([
                'date' => $firstCondition->date,
                'disease_condition' => $firstCondition->disease_name . ': ' . $firstCondition->description,
                'medications' => $firstCondition->medications,
                'description' => $firstCondition->description,
                'attachments' => $firstCondition->attachments,
            ]);

         
            $firstCondition->delete();

            return back()->with('success', 'The record has been deleted and the first state has been converted to a record!');
        } else {
         
            $patientRecord->delete();
            return redirect()->route('doctor.search-patients')->with('success', 'The medical record has been permanently deleted!');
        }
    }

   
    private function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }


    public function downloadAttachment($recordId, $attachmentIndex)
    {
        $patientRecord = PatientRecord::findOrFail($recordId);
        
        $attachments = $patientRecord->attachments ?? [];
        if (!isset($attachments[$attachmentIndex])) {
            abort(404, 'The file does not exist.');
        }

        $attachment = $attachments[$attachmentIndex];
        $filePath = $attachment['file_path'];
        
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'The file is not found on the server.');
        }

        return Storage::disk('public')->download($filePath, $attachment['file_name']);
    }
}