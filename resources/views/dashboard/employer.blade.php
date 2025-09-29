@extends('layouts.app')

@section('title', 'لوحة تحكم صاحب العمل')

@section('content')
  <h1>مرحبا، {{ auth()->user()->name }}</h1>
  <div class="row mt-4">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm text-center">
        <h4>وظائفك المنشورة</h4>
        <p class="display-6">{{ $jobsCount }}</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 shadow-sm text-center">
        <h4>عدد التقديمات</h4>
        <p class="display-6">{{ $applicationsCount }}</p>
      </div>
    </div>
  </div>
@endsection
