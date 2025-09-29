@extends('layouts.app')

@section('title', 'قائمة الوظائف')

@section('content')
  <h1 class="mb-4">الوظائف المتاحة</h1>

  {{-- البحث والفلترة --}}
  <form method="GET" action="{{ route('jobs.index') }}" class="row g-3 mb-4">
    <div class="col-md-4">
      <input type="text" name="search" class="form-control" placeholder="ابحث بعنوان الوظيفة أو الشركة"
             value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
      <input type="text" name="location" class="form-control" placeholder="الموقع"
             value="{{ request('location') }}">
    </div>
    <div class="col-md-3">
      <select name="type" class="form-select">
        <option value="">-- نوع الوظيفة --</option>
        <option value="full-time" {{ request('type')=='full-time' ? 'selected' : '' }}>دوام كامل</option>
        <option value="part-time" {{ request('type')=='part-time' ? 'selected' : '' }}>دوام جزئي</option>
        <option value="remote" {{ request('type')=='remote' ? 'selected' : '' }}>عن بُعد</option>
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">بحث</button>
    </div>
  </form>

  {{-- قائمة الوظائف --}}
  <div class="row">
    @forelse($jobs as $job)
      <div class="col-md-4">
        <div class="card mb-4 shadow-sm">
          @if($job->company_logo)
            <img src="{{ asset('storage/'.$job->company_logo) }}" class="card-img-top" alt="شعار الشركة">
          @endif
          <div class="card-body">
            <h5 class="card-title">{{ $job->title }}</h5>
            <p class="card-text">{{ Str::limit($job->description, 100) }}</p>
            <small class="text-muted">{{ $job->company_name }} - {{ $job->location }}</small><br>
            <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-primary btn-sm mt-2">عرض التفاصيل</a>
          </div>
        </div>
      </div>
    @empty
      <p class="text-muted">لا توجد وظائف مطابقة للبحث.</p>
    @endforelse
  </div>

  {{-- Pagination --}}
  <div class="mt-3">
    {{ $jobs->links() }}
  </div>
@endsection
