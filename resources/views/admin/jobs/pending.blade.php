@extends('layouts.app')

@section('title', 'وظائف قيد المراجعة')

@section('content')
  <h1>وظائف بانتظار المراجعة</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @foreach($jobs as $job)
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h5>{{ $job->title }}</h5>
        <p>{{ $job->company_name }} - {{ $job->location }}</p>

        <div class="mb-2">
          <form action="{{ route('admin.jobs.approve', $job->id) }}" method="POST" style="display:inline;">
            @csrf
            <button class="btn btn-success btn-sm">موافقة</button>
          </form>
          <form action="{{ route('admin.jobs.reject', $job->id) }}" method="POST" style="display:inline;">
            @csrf
            <button class="btn btn-danger btn-sm">رفض</button>
          </form>
        </div>

        @if($job->applications->count())
          <h6>التقديمات:</h6>
          <ul class="list-group">
            @foreach($job->applications as $app)
              <li class="list-group-item">
                <strong>{{ $app->candidate->name }}</strong>  
                - {{ $app->cover_letter }}

                @if($app->resume_path)
                  <a href="{{ asset('storage/'.$app->resume_path) }}" target="_blank" class="btn btn-link btn-sm">
                    عرض السيرة الذاتية
                  </a>
                @endif
              </li>
            @endforeach
          </ul>
        @else
          <p class="text-muted">لا يوجد تقديمات بعد.</p>
        @endif

      </div>
    </div>
  @endforeach
@endsection

