<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Admin dashboard
    public function admin()
    {
        $totalUsers = User::count();
        $totalJobs = Job::count();
        $totalApplications = Application::count();
        $pendingApplications = Application::where('status', 'pending')->count();

        return view('dashboard.admin', compact('totalUsers', 'totalJobs', 'totalApplications', 'pendingApplications'));
    }

    // Employer dashboard
    public function employer()
    {
        $jobs = auth()->user()->jobs()->latest()->paginate(10);
        $totalJobs = auth()->user()->jobs()->count();
        $totalApplications = Application::whereHas('job', function ($query) {
            $query->where('user_id', auth()->id());
        })->count();
        $pendingApplications = Application::whereHas('job', function ($query) {
            $query->where('user_id', auth()->id());
        })->where('status', 'pending')->count();

        return view('dashboard.employer', compact('jobs', 'totalJobs', 'totalApplications', 'pendingApplications'));
    }

    // Applicant dashboard
    public function applicant()
    {
        $applications = auth()->user()->applications()->with('job')->latest()->paginate(10);
        $totalApplications = auth()->user()->applications()->count();
        $acceptedApplications = auth()->user()->applications()->where('status', 'accepted')->count();
        $rejectedApplications = auth()->user()->applications()->where('status', 'rejected')->count();

        return view('dashboard.applicant', compact('applications', 'totalApplications', 'acceptedApplications', 'rejectedApplications'));
    }
}
