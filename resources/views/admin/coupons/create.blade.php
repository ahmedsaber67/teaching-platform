@extends('layouts.admin')

@section('title', 'كوبون جديد')

@section('content')
  <h1 style="font-size:1.4rem">كوبون جديد</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.coupons.store') }}">
      @csrf
      @include('admin.coupons._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
      <a class="btn btn--ghost" href="{{ route('admin.coupons.index') }}" style="margin-top:1rem">رجوع</a>
    </form>
  </div>
@endsection
