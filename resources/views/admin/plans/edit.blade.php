@extends('layouts.admin')

@section('title', 'تعديل باقة')

@section('content')
  <h1 style="font-size:1.4rem">{{ $plan->name }}</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.courses.plans.update', [$course, $plan]) }}">
      @csrf
      @method('PUT')
      @include('admin.plans._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
    </form>

    <form method="POST" action="{{ route('admin.courses.plans.destroy', [$course, $plan]) }}" style="margin-top:1.5rem" onsubmit="return confirm('حذف الباقة؟')">
      @csrf
      @method('DELETE')
      <button class="btn btn--ghost btn--sm" type="submit">حذف الباقة</button>
    </form>
  </div>
@endsection
