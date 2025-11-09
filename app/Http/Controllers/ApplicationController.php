<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // Show all applications for current user
    public function index()
    {
        if (auth()->user()->isApplicant()) {
            $applications = auth()->user()->applications()->with('job')->latest()->paginate(10);
            return view('applications.index', compact('applications'));
        }

        if (auth()->user()->isEmployer()) {
            $applications = Application::whereHas('job', function ($query) {
                $query->where('user_id', auth()->id());
            })->with('job', 'user')->latest()->paginate(10);
            return view('applications.employer-list', compact('applications'));
        }
    }

    // Show application form
    public function create(Job $job)
    {
        // Check if already applied
        if (auth()->user()->applications()->where('job_id', $job->id)->exists()) {
            return redirect()->back()->with('error', 'You have already applied to this job!');
        }

        return view('applications.create', compact('job'));
    }

    // Store application
    public function store(Request $request, Job $job)
    {
        $validated = $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'cover_letter' => 'nullable|string|max:1000',
        ]);

        // Upload resume
        $resumePath = $request->file('resume')->store('resumes', 'public');

        Application::create([
            'job_id' => $job->id,
            'user_id' => auth()->id(),
            'resume_path' => $resumePath,
            'cover_letter' => $validated['cover_letter'] ?? null,
        ]);

        return redirect('/applicant/applications')->with('success', 'Application submitted successfully!');
    }

    // View single application
    public function show(Application $application)
    {
        $this->authorize('view', $application);
        return view('applications.show', compact('application'));
    }

    // Accept application (employer only)
    public function accept(Application $application)
    {
        $this->authorize('update', $application);
        $application->update(['status' => 'accepted']);

        return redirect()->back()->with('success', 'Application accepted!');
    }

    // Reject application (employer only)
    public function reject(Application $application)
    {
        $this->authorize('update', $application);
        $application->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Application rejected!');
    }

    // Download resume
    public function downloadResume(Application $application)
    {
        return \Storage::disk('public')->download($application->resume_path);
    }
}
