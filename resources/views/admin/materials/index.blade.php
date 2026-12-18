@extends('layouts.admin')

@section('title', 'مواد '.$course->title)

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <h1 style="font-size:1.4rem;margin:0">مواد: {{ $course->title }}</h1>
    <a class="btn btn--primary btn--sm" href="{{ route('admin.courses.materials.create', $course) }}">ملف جديد</a>
  </div>

  <div class="card" style="margin-top:1rem;overflow-x:auto">
    <table class="admin-table">
      <thead><tr><th>#</th><th>العنوان</th><th>النوع</th><th>المسار</th><th>الحجم</th><th>عام</th><th></th></tr></thead>
      <tbody>
        @foreach ($materials as $material)
          <tr>
            <td class="mono">{{ $material->sort_order }}</td>
            <td>{{ $material->title }}</td>
            <td>{{ $material->typeLabel() }}</td>
            <td>{{ $material->track }}</td>
            <td class="mono">{{ $material->size_label }}</td>
            <td>{{ $material->is_public ? 'نعم' : 'للمشتركين' }}</td>
            <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.materials.edit', [$course, $material]) }}">تعديل</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <p style="margin-top:1rem"><a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.index') }}">رجوع للكورسات</a></p>
@endsection
