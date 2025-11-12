<?php

namespace App\Http\Controllers;

use App\Models\CoverLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoverLetterController extends Controller
{
    /**
     * Display the cover letter page.
     */
    public function index()
    {
        $coverLetter = CoverLetter::firstWhere('user_id', Auth::id());
        return view('cover_letter.index', compact('coverLetter'));
    }

    /**
     * Show the form to create a new cover letter.
     */
    public function create()
    {
        $coverLetter = CoverLetter::firstWhere('user_id', Auth::id());
        if ($coverLetter) {
            return redirect()->route('cover_letter.edit');
        }

        return view('cover_letter.create');
    }

    /**
     * Store a new cover letter.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cover_letter' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (str_word_count($value) > 500) {
                        $fail('The '.$attribute.' may not exceed 500 words.');
                    }
                },
            ],
        ]);

        CoverLetter::updateOrCreate(
            ['user_id' => Auth::id()],
            ['cover_letter' => $request->cover_letter]
        );

        return redirect()->route('cover_letter.index')
            ->with('success', 'Cover letter saved successfully.');
    }

    /**
     * Show the form to edit an existing cover letter.
     */
    public function edit()
    {
        $coverLetter = CoverLetter::firstWhere('user_id', Auth::id());

        if (!$coverLetter) {
            return redirect()->route('cover_letter.create');
        }

        return view('cover_letter.edit', compact('coverLetter'));
    }

    /**
     * Update the cover letter.
     */
   public function update(Request $request)
{
    $request->validate([
        'cover_letter' => [
            'required',
            'string',
            function ($attribute, $value, $fail) {
                if (str_word_count($value) > 500) {
                    $fail('The '.$attribute.' may not exceed 500 words.');
                }
            },
        ],
    ]);

    // Create or update in one call
    CoverLetter::updateOrCreate(
        ['user_id' => Auth::id()],
        ['cover_letter' => $request->cover_letter]
    );

    return redirect()->route('cover_letter.index')
        ->with('success', 'Cover letter updated successfully.');
}

}
