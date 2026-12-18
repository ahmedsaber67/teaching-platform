@extends('layouts.admin')

@section('title', 'حصص '.$course->title)

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <h1 style="font-size:1.4rem;margin:0">حصص: {{ $course->title }}</h1>
    <a class="btn btn--primary btn--sm" href="{{ route('admin.courses.lessons.create', $course) }}">حصة جديدة</a>
  </div>

  <div class="card" style="margin-top:1rem;overflow-x:auto">
    <table class="admin-table">
      <thead><tr><th>#</th><th>الكود</th><th>العنوان</th><th>معاينة</th><th>منشور</th><th>فيديو</th><th></th></tr></thead>
      <tbody>
        @foreach ($lessons as $lesson)
          <tr>
            <td class="mono">{{ $lesson->sort_order }}</td>
            <td class="mono">{{ $lesson->code }}</td>
            <td>{{ $lesson->title }}</td>
            <td>{{ $lesson->is_free_preview ? 'نعم' : '—' }}</td>
            <td>{{ $lesson->is_published ? 'نعم' : 'لا' }}</td>
            <td class="mono" style="font-size:.75rem">{{ $lesson->video_url ? 'مرفوع' : '—' }}</td>
            <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.lessons.edit', [$course, $lesson->id]) }}">تعديل</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <p style="margin-top:1rem"><a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.index') }}">رجوع للكورسات</a></p>
@endsection
