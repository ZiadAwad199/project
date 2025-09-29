@extends('layouts.app')

@section('title', 'لوحة تحكم المرشح')

@section('content')
  <h1>مرحبا، {{ auth()->user()->name }}</h1>
  <div class="card p-3 shadow-sm text-center mt-4">
    <h4>عدد الوظائف التي قدمت عليها</h4>
    <p class="display-6">{{ $applicationsCount }}</p>
  </div>
@endsection
