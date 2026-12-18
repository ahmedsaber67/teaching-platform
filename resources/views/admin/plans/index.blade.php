@extends('layouts.admin')

@section('title', 'باقات '.$course->title)

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <h1 style="font-size:1.4rem;margin:0">باقات: {{ $course->title }}</h1>
    <a class="btn btn--primary btn--sm" href="{{ route('admin.courses.plans.create', $course) }}">باقة جديدة</a>
  </div>

  <div class="card" style="margin-top:1rem;overflow-x:auto">
    <table class="admin-table">
      <thead><tr><th>الاسم</th><th>النوع</th><th>السعر</th><th>المدة</th><th>مفعّلة</th><th></th></tr></thead>
      <tbody>
        @foreach ($plans as $plan)
          <tr>
            <td>{{ $plan->name }}</td>
            <td>{{ $plan->billingLabel() }}</td>
            <td class="mono">{{ number_format($plan->price(), 2) }} {{ $plan->currency }}</td>
            <td class="mono">{{ $plan->isLifetime() ? '—' : ($plan->duration_days.' يوم') }}</td>
            <td>{{ $plan->is_active ? 'نعم' : 'لا' }}</td>
            <td><a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.plans.edit', [$course, $plan]) }}">تعديل</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <p style="margin-top:1rem"><a class="btn btn--ghost btn--sm" href="{{ route('admin.courses.index') }}">رجوع للكورسات</a></p>
@endsection
