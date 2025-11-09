<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    // Show all jobs (public listing)
    public function index()
    {
        $jobs = Job::where('status', 'open')->latest()->paginate(10);
        return view('jobs.index', compact('jobs'));
    }

    // Show single job detail
    public function show(Job $job)
    {
        return view('jobs.show', compact('job'));
    }

    // Show create job form (employer only)
    public function create()
    {
        return view('jobs.create');
    }

    // Store new job (employer only)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'job_type' => 'required|string|in:Full-time,Part-time,Contract',
        ]);

        auth()->user()->jobs()->create($validated);

        return redirect('/employer/dashboard')->with('success', 'Job posted successfully!');
    }

    // Show edit job form (employer only)
    public function edit(Job $job)
    {
        $this->authorize('update', $job);
        return view('jobs.edit', compact('job'));
    }

    // Update job (employer only)
    public function update(Request $request, Job $job)
    {
        $this->authorize('update', $job);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'job_type' => 'required|string|in:Full-time,Part-time,Contract',
        ]);

        $job->update($validated);

        return redirect('/employer/dashboard')->with('success', 'Job updated successfully!');
    }

    // Close job (employer only)
    public function close(Job $job)
    {
        $this->authorize('update', $job);
        $job->update(['status' => 'closed']);

        return redirect('/employer/dashboard')->with('success', 'Job closed successfully!');
    }

    // Delete job (employer only)
    public function destroy(Job $job)
    {
        $this->authorize('delete', $job);
        $job->delete();

        return redirect('/employer/dashboard')->with('success', 'Job deleted successfully!');
    }
}
