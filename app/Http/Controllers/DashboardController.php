<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $data = [
                'jobsCount' => Job::count(),
                'applicationsCount' => Application::count(),
                'usersCount' => User::count(),
            ];
            return view('dashboard.admin', $data);
        }

        if ($user->role === 'employer') {
            $jobs = Job::where('employer_id', $user->id)->pluck('id');
            $data = [
                'jobsCount' => $jobs->count(),
                'applicationsCount' => Application::whereIn('job_id', $jobs)->count(),
            ];
            return view('dashboard.employer', $data);
        }

        if ($user->role === 'candidate') {
            $data = [
                'applicationsCount' => Application::where('candidate_id', $user->id)->count(),
            ];
            return view('dashboard.candidate', $data);
        }

        return redirect('/');
    }
}
