<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;

class JobApprovalController extends Controller
{
    // عرض الوظائف قيد المراجعة
    public function index() {
        $jobs = Job::where('approved', false)->get();
        return view('admin.jobs.pending', compact('jobs'));
    }

    // الموافقة على وظيفة
    public function approve(Job $job) {
        $job->update(['approved' => true]);
        return back()->with('success', 'تمت الموافقة على الوظيفة');
    }

    // رفض وظيفة
    public function reject(Job $job) {
        $job->delete();
        return back()->with('success', 'تم رفض الوظيفة وحذفها');
    }
}
