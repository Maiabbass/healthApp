<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiseaseCondition;
use App\Models\PatientRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DiseaseConditionController extends Controller
{
  
    public function store(Request $request)
    {
        $request->validate([
            'patient_record_id' => 'required|exists:patient_records,id',
            'disease_name' => 'required|string|max:255',
            'description' => 'required|string',
            'medications' => 'nullable|string',
            'date' => 'required|date',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:5120',
        ]);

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

        $condition = DiseaseCondition::create([
            'patient_record_id' => $request->patient_record_id,
            'doctor_id' => Auth::id(),
            'disease_name' => $request->disease_name,
            'description' => $request->description,
            'medications' => $request->medications,
            'date' => $request->date,
            'attachments' => $attachments,
        ]);

        return back()->with('success', 'The medical condition has been successfully added!');
    }

  
    public function update(Request $request, $id)
    {
        $condition = DiseaseCondition::findOrFail($id);


        if ($condition->doctor_id !== Auth::id()) {
            return back()->withErrors(['error' => 'You cannot change this status!']);
        }

        $request->validate([
            'disease_name' => 'required|string|max:255',
            'description' => 'required|string',
            'medications' => 'nullable|string',
            'date' => 'required|date',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,txt|max:5120',
        ]);

        $attachments = $condition->attachments ?? [];
        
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

        $condition->update([
            'disease_name' => $request->disease_name,
            'description' => $request->description,
            'medications' => $request->medications,
            'date' => $request->date,
            'attachments' => $attachments,
        ]);

        return back()->with('success', 'The medical condition has been successfully updated!');
    }

  
    public function destroy($id)
    {
        $condition = DiseaseCondition::findOrFail($id);

   
        if ($condition->doctor_id !== Auth::id()) {
            return back()->withErrors(['error' => 'You cannot delete this status!']);
        }

        $condition->delete();

        return back()->with('success', 'The medical condition has been successfully deleted!');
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

    
    public function downloadAttachment($conditionId, $attachmentIndex)
    {
        $condition = DiseaseCondition::findOrFail($conditionId);
        
        $attachments = $condition->attachments ?? [];
        if (!isset($attachments[$attachmentIndex])) {
            abort(404, 'The file does not exist.');
        }

        $attachment = $attachments[$attachmentIndex];
        $filePath = $attachment['file_path'];
        
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'The file does not exist on the server');
        }

        return Storage::disk('public')->download($filePath, $attachment['file_name']);
    }
}