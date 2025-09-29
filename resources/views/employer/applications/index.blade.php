@extends('layouts.app')

@section('title', 'التقديمات على وظائفك')

@section('content')
  <h1 class="mb-4">التقديمات على وظائفك</h1>

  @forelse($jobs as $job)
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h5>{{ $job->title }}</h5>
        <p class="text-muted">{{ $job->company_name }} - {{ $job->location }}</p>

        @if($job->applications->count())
          <h6>التقديمات:</h6>
          <ul class="list-group">
            @foreach($job->applications as $app)
              <li class="list-group-item">
                <strong>{{ $app->candidate->name }}</strong>  
                <p class="mb-1">{{ $app->cover_letter }}</p>

                @if($app->resume_path)
                  <a href="{{ asset('storage/'.$app->resume_path) }}" target="_blank" class="btn btn-link btn-sm">
                    عرض السيرة الذاتية
                  </a>
                @endif
              </li>
            @endforeach
          </ul>
        @else
          <p class="text-muted">لا يوجد تقديمات لهذه الوظيفة.</p>
        @endif

      </div>
    </div>
  @empty
    <p class="text-muted">لم تنشر أي وظائف بعد.</p>
  @endforelse
@endsection
