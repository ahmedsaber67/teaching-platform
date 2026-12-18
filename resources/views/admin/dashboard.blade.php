@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
  <h1 style="font-size:1.5rem;margin-bottom:1rem">نظرة عامة</h1>

  <div class="grid grid--3">
    <div class="card center">
      <p class="mono" style="font-size:2rem;margin:0;color:var(--green)">{{ $stats['students'] }}</p>
      <p class="card__text">طالب مسجل</p>
    </div>
    <div class="card center">
      <p class="mono" style="font-size:2rem;margin:0;color:var(--green)">{{ $stats['active_subscriptions'] }}</p>
      <p class="card__text">اشتراك نشط</p>
    </div>
    <div class="card center">
      <p class="mono" style="font-size:2rem;margin:0;color:var(--green)">{{ number_format($stats['revenue'], 0) }}</p>
      <p class="card__text">ج.م محصّل</p>
    </div>
  </div>

  <div class="grid grid--3" style="margin-top:1.5rem">
    <div class="card center">
      <p class="mono" style="font-size:2rem;margin:0">{{ $stats['pending_payments'] }}</p>
      <p class="card__text">دفعة بانتظار التأكيد</p>
    </div>
    <div class="card center">
      <p class="mono" style="font-size:2rem;margin:0">{{ $stats['new_leads'] }}</p>
      <p class="card__text">طلب جديد</p>
    </div>
    <div class="card center">
      <p class="mono" style="font-size:2rem;margin:0">{{ $stats['courses'] }}</p>
      <p class="card__text">كورس</p>
    </div>
  </div>

  <p style="margin-top:1.5rem">
    <a class="btn btn--primary btn--sm" href="{{ route('admin.courses.create') }}">كورس جديد</a>
    <a class="btn btn--ghost btn--sm" href="{{ route('admin.payments.index') }}">تأكيد المدفوعات</a>
  </p>
@endsection
