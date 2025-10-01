@extends('layouts.app')

@section('title', $job->title)

@section('content')
  <h1>{{ $job->title }}</h1>
  <p class="text-muted">{{ $job->company_name }} - {{ $job->location }}</p>

  <div class="card p-3 mb-4">
    <h4>الوصف</h4>
    <p>{{ $job->description }}</p>
    <h4>المتطلبات</h4>
    <p>{{ $job->requirements ?? 'لا يوجد' }}</p>
    <h4>الراتب</h4>
    <p>{{ $job->salary ?? 'غير محدد' }}</p>
    <h4>الموعد النهائي</h4>
    <p>{{ $job->deadline ?? 'غير محدد' }}</p>
  </div>

  @auth
    @if(auth()->user()->isCandidate())
      <form method="POST" action="{{ route('applications.store', $job->id) }}" enctype="multipart/form-data" class="card p-3 shadow-sm">
  @csrf
  <h5>قدم على الوظيفة</h5>

  <div class="mb-3">
    <label class="form-label">رسالة مرفقة</label>
    <textarea name="cover_letter" class="form-control" required></textarea>
  </div>
  {{-- // اضافه رقم هاتف  --}}
  <div class="mb-3">
    <label class="form-label">رقم الهاتف</label>
    <input type="text" name="phone_number" class="form-control" required>

  <div class="mb-3">
    <label class="form-label">ارفع سيرتك الذاتية (PDF/DOC)</label>
    <input type="file" name="resume" class="form-control" required>
  </div>

  <button class="btn btn-success">تقديم</button>
</form>

    @endif
  @endauth
@endsection
