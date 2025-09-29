<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
public function employerIndex()
{
    $jobs = Job::where('employer_id', auth()->id())
                ->with('applications.candidate')
                ->get();

    return view('employer.applications.index', compact('jobs'));
}


    // تقديم على وظيفة
    public function store(Request $request, Job $job) {
    $request->validate([
        'cover_letter' => 'required|string|min:10',
        'resume' => 'required|mimes:pdf,doc,docx|max:4096',
    ]);

    $resumePath = null;
    if ($request->hasFile('resume')) {
        $resumePath = $request->file('resume')->store('resumes', 'public');
    }

    Application::create([
        'job_id' => $job->id,
        'candidate_id' => Auth::id(),
        'cover_letter' => $request->cover_letter,
        'resume_path' => $resumePath,
    ]);

    return back()->with('success', 'تم التقديم بنجاح');
}


}

