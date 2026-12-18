@extends('layouts.admin')

@section('title', 'تعديل كورس')

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <h1 style="font-size:1.4rem;margin:0">{{ $course->title }}</h1>
    <div>
      <a class="btn btn--ghost btn--sm" href="{{ route('courses.show', $course) }}">شوف على الموقع</a>
      <a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.lessons.index', $course) }}">الحصص</a>
      <a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.plans.index', $course) }}">الباقات</a>
    </div>
  </div>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.courses.update', $course) }}">
      @csrf
      @method('PUT')
      @include('admin.courses._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
    </form>

    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" style="margin-top:1.5rem" onsubmit="return confirm('حذف الكورس وكل حصصه ومواده؟')">
      @csrf
      @method('DELETE')
      <button class="btn btn--ghost btn--sm" type="submit">حذف الكورس</button>
    </form>
  </div>
@endsection
