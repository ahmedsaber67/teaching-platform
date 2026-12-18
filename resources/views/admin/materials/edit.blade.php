@extends('layouts.admin')

@section('title', 'تعديل ملف')

@section('content')
  <h1 style="font-size:1.4rem">{{ $material->title }}</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.courses.materials.update', [$course, $material]) }}">
      @csrf
      @method('PUT')
      @include('admin.materials._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
    </form>

    <form method="POST" action="{{ route('admin.courses.materials.destroy', [$course, $material]) }}" style="margin-top:1.5rem" onsubmit="return confirm('حذف الملف؟')">
      @csrf
      @method('DELETE')
      <button class="btn btn--ghost btn--sm" type="submit">حذف الملف</button>
    </form>
  </div>
@endsection
