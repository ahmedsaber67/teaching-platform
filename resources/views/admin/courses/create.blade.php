@extends('layouts.admin')

@section('title', 'كورس جديد')

@section('content')
  <h1 style="font-size:1.4rem">كورس جديد</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.courses.store') }}">
      @csrf
      @include('admin.courses._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
      <a class="btn btn--ghost" href="{{ route('admin.courses.index') }}" style="margin-top:1rem">رجوع</a>
    </form>
  </div>
@endsection
