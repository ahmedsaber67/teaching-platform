@extends('layouts.admin')

@section('title', 'تعديل كوبون')

@section('content')
  <h1 style="font-size:1.4rem">{{ $coupon->code }}</h1>

  <div class="card" style="margin-top:1rem;padding:clamp(16px,3vw,28px)">
    <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}">
      @csrf
      @method('PUT')
      @include('admin.coupons._form')
      <button class="btn btn--primary" type="submit" style="margin-top:1rem">حفظ</button>
    </form>

    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" style="margin-top:1.5rem" onsubmit="return confirm('حذف الكوبون؟')">
      @csrf
      @method('DELETE')
      <button class="btn btn--ghost btn--sm" type="submit">حذف</button>
    </form>
  </div>
@endsection
