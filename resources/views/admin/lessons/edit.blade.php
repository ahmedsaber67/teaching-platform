@extends('layouts.admin')

@section('title', 'تعديل حصة')

@section('content')
  <h1 style="font-size:1.4rem">{{ $lesson->code }} — {{ $lesson->title }}</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.courses.lessons.update', [$course, $lesson->id]) }}">
      @csrf
      @method('PUT')
      @include('admin.lessons._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
    </form>

    <form method="POST" action="{{ route('admin.courses.lessons.destroy', [$course, $lesson->id]) }}" style="margin-top:1.5rem" onsubmit="return confirm('حذف الحصة؟')">
      @csrf
      @method('DELETE')
      <button class="btn btn--ghost btn--sm" type="submit">حذف الحصة</button>
    </form>
  </div>
@endsection
