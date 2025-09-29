<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    // عرض كل الوظائف (Public)
public function index(Request $request)
{
    $query = Job::where('approved', true);

    // بحث بالعنوان أو اسم الشركة
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%'.$request->search.'%')
              ->orWhere('company_name', 'like', '%'.$request->search.'%');
        });
    }

    // فلترة بالمكان
    if ($request->filled('location')) {
        $query->where('location', 'like', '%'.$request->location.'%');
    }

    // فلترة بنوع الوظيفة
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    $jobs = $query->latest()->paginate(6);

    return view('jobs.index', compact('jobs'));
}

    // عرض فورم إضافة وظيفة (Employer)
    public function create() {
    return view('jobs.create');
    }

    // حفظ وظيفة جديدة
    public function store(Request $request) 
    {
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'company_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);
    Job::create([
        'employer_id' => Auth::id(),
        'title' => $request->title,
        'description' => $request->description,
        'requirements' => $request->requirements,
        'salary' => $request->salary,
        'location' => $request->location,
        'type' => $request->type,
        'deadline' => $request->deadline,
        'company_name' => $request->company_name,
        'company_logo' => $request->campany_logo,
    ]);

    return redirect()->route('jobs.index')->with('success', 'تم إرسال الوظيفة للمراجعة');
}



    // عرض تفاصيل وظيفة
    public function show(Job $job) {
        return view('jobs.show', compact('job'));
    }
}
