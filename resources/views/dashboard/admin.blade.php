@extends('layouts.app')

@section('title', 'لوحة تحكم الأدمن')

@section('content')
  <h1>مرحبا، {{ auth()->user()->name }}</h1>
  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card p-3 shadow-sm text-center">
        <h4>عدد الوظائف</h4>
        <p class="display-6">{{ $jobsCount }}</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm text-center">
        <h4>عدد التقديمات</h4>
        <p class="display-6">{{ $applicationsCount }}</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm text-center">
        <h4>عدد المستخدمين</h4>
        <p class="display-6">{{ $usersCount }}</p>
      </div>
    </div>
  </div>
@endsection
