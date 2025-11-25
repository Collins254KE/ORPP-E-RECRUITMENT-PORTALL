<?php

namespace App\Http\Controllers;

use App\Models\AcademicRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicRecordController extends Controller
{
    public function create()
    {
        return view('user.academic_records.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'qualification_code'   => 'required|string|max:255',
            'qualification_name'   => 'required|string|max:255',
            'qualification_cadre'  => 'required|string|max:255',
            'graduation_date'      => 'required|date|before_or_equal:2025-01-01',
            'institution_name'     => 'required|string|max:255',
            'file'                 => 'required|file|mimes:pdf|max:2048',
        ]);

        try {
            // Store PDF file
            $filePath = $request->file('file')->store('user.academic_records');

            AcademicRecord::create([
                'qualification_code'  => $validated['qualification_code'],
                'qualification_name'  => $validated['qualification_name'],
                'qualification_cadre' => $validated['qualification_cadre'],
                'graduation_date'     => $validated['graduation_date'],
                'institution_name'    => $validated['institution_name'],
                'file_path'           => $filePath,
                'user_id'             => Auth::id(),
            ]);

            return redirect()->route('academic_records.index')
                ->with('success', 'Academic record created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create academic record.'])->withInput();
        }
    }

    public function edit($id)
    {
        $academicRecord = AcademicRecord::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('user.academic_records.edit', compact('academicRecord'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'qualification_code'  => 'required|string|max:255',
            'qualification_name'  => 'required|string|max:255',
            'qualification_cadre' => 'required|string|max:255',
            'graduation_date'     => 'required|date',
            'institution_name'    => 'required|string|max:255',
            'file'                => 'nullable|file|mimes:pdf|max:2048',
        ]);

        try {
            $academicRecord = AcademicRecord::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $academicRecord->update([
                'qualification_code'  => $validated['qualification_code'],
                'qualification_name'  => $validated['qualification_name'],
                'qualification_cadre' => $validated['qualification_cadre'],
                'graduation_date'     => $validated['graduation_date'],
                'institution_name'    => $validated['institution_name'],
            ]);

            if ($request->hasFile('file')) {
                $filePath = $request->file('file')->store('user.academic_records');
                $academicRecord->update(['file_path' => $filePath]);
            }

            return redirect()->route('academic_records.index')
                ->with('success', 'Academic record updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update academic record.'])->withInput();
        }
    }

    public function index()
    {
        // Sort academic records: latest first
        $records = AcademicRecord::where('user_id', Auth::id())
            ->orderBy('graduation_date', 'desc')
            ->get();

        return view('user.academic_records.index', compact('records'));
    }

    public function destroy($id)
    {
        $academicRecord = AcademicRecord::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $academicRecord->delete();

        return redirect()->route('academic_records.index')
            ->with('success', 'Academic record deleted successfully.');
    }
}
