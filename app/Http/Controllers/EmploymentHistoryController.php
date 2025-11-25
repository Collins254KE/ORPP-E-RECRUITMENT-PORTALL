<?php

namespace App\Http\Controllers;

use App\Models\EmploymentHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EmploymentHistoryController extends Controller
{
    public function create()
    {
        return view('user.employment_history.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'employer_name' => 'required|string|max:255',
            'job_position' => 'required|string|max:255',
            'date_joined' => 'required|date',
            'date_left' => 'nullable|date|after_or_equal:date_joined',
            'roles_responsibilities' => 'required|string|max:250',
        ]);

        EmploymentHistory::create([
            'employer_name' => $request->employer_name,
            'job_position' => $request->job_position,
            'date_joined' => $request->date_joined,
            'date_left' => $request->date_left,
            'roles_responsibilities' => $request->roles_responsibilities,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('employment_history.index')
                         ->with('success', 'Work Experience created successfully.');
    }

    public function edit($id)
    {
        $employmentHistory = EmploymentHistory::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('user.employment_history.edit', compact('employmentHistory'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'employer_name' => 'required|string|max:255',
            'job_position' => 'required|string|max:255',
            'date_joined' => 'required|date',
            'date_left' => 'nullable|date|after_or_equal:date_joined',
            'roles_responsibilities' => 'required|string|max:250',
        ]);

        $employmentHistory = EmploymentHistory::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $employmentHistory->update($request->only([
            'employer_name', 'job_position', 'date_joined', 'date_left', 'roles_responsibilities'
        ]));

        return redirect()->route('employment_history.index')
                         ->with('success', 'Work Experience updated successfully.');
    }

    public function index()
    {
        // PostgreSQL-friendly sorting: ongoing jobs first (date_left IS NULL), then by date_left descending, then date_joined descending
        $employmentHistories = EmploymentHistory::where('user_id', Auth::id())
            ->orderByRaw('date_left IS NULL DESC')
            ->orderByDesc('date_left')
            ->orderByDesc('date_joined')
            ->get();

        return view('user.employment_history.index', compact('employmentHistories'));
    }

    public function destroy($id)
    {
        $employmentHistory = EmploymentHistory::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $employmentHistory->delete();

        return redirect()->route('employment_history.index')
                         ->with('success', 'Work Experience deleted successfully.');
    }
}
