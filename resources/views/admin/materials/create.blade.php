@extends('layouts.admin')

@section('title', 'ملف جديد')

@section('content')
  <h1 style="font-size:1.4rem">ملف جديد — {{ $course->title }}</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.courses.materials.store', $course) }}">
      @csrf
      @include('admin.materials._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
      <a class="btn btn--ghost" href="{{ route('admin.courses.materials.index', $course) }}" style="margin-top:1rem">رجوع</a>
    </form>
  </div>
@endsection
