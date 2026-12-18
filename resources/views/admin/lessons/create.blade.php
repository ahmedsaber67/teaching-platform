@extends('layouts.admin')

@section('title', 'حصة جديدة')

@section('content')
  <h1 style="font-size:1.4rem">حصة جديدة — {{ $course->title }}</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.courses.lessons.store', $course) }}">
      @csrf
      @include('admin.lessons._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
      <a class="btn btn--ghost" href="{{ route('admin.courses.lessons.index', $course) }}" style="margin-top:1rem">رجوع</a>
    </form>
  </div>
@endsection
