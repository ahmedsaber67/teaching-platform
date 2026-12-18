@extends('layouts.admin')

@section('title', 'الكورسات')

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <h1 style="font-size:1.5rem;margin:0">الكورسات</h1>
    <a class="btn btn--primary btn--sm" href="{{ route('admin.courses.create') }}">كورس جديد</a>
  </div>

  <div class="card" style="margin-top:1rem;overflow-x:auto">
    <table class="admin-table">
      <thead>
        <tr>
          <th>#</th><th>العنوان</th><th>المسار</th><th>حصص</th><th>باقات</th><th>مشتركين</th><th>الحالة</th><th></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($courses as $course)
          <tr>
            <td class="mono">{{ $course->sort_order }}</td>
            <td>
              <a href="{{ route('admin.courses.edit', $course) }}">{{ $course->title }}</a>
              <div class="muted mono" style="font-size:.72rem">{{ $course->slug }}</div>
            </td>
            <td>{{ $course->trackLabel() }}</td>
            <td class="mono">{{ $course->lessons_count }}</td>
            <td class="mono">{{ $course->plans_count }}</td>
            <td class="mono">{{ $course->subscriptions_count }}</td>
            <td>
              @if ($course->is_published)
                <span class="badge badge--solid">منشور</span>
              @else
                <span class="badge badge--muted">مسودة</span>
              @endif
            </td>
            <td>
              <a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.lessons.index', $course) }}">الحصص</a>
              <a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.plans.index', $course) }}">الباقات</a>
              <a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.materials.index', $course) }}">المواد</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div style="margin-top:1rem">{{ $courses->links() }}</div>
@endsection
