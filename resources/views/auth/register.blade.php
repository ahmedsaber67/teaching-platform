@extends('layouts.app')

@section('title', 'حساب جديد — '.config('brand.name'))

@section('content')
  <section class="section">
    <div class="wrap" style="max-width:520px">
      <div class="card" style="padding:clamp(20px,3vw,32px)">
        <h1 style="font-size:1.4rem">حساب جديد</h1>
        <p class="card__text" style="margin-bottom:1.2rem">اعمل حساب عشان تشترك وتفتح الحصص.</p>

        @if ($errors->any())
          <div class="card" style="border-color:#ff6b6b;margin-bottom:1rem">
            <ul style="margin:0;padding-inline-start:1.2rem">
              @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
          </div>
        @endif

        <form class="form" method="POST" action="{{ route('register.store') }}">
          @csrf
          <div class="field">
            <label for="name">الاسم</label>
            <input id="name" name="name" type="text" required value="{{ old('name') }}">
          </div>
          <div class="field">
            <label for="email">الإيميل</label>
            <input id="email" name="email" type="email" required dir="ltr" value="{{ old('email') }}">
          </div>
          <div class="field">
            <label for="phone">الموبايل / واتساب <span class="hint">(اختياري)</span></label>
            <input id="phone" name="phone" type="tel" inputmode="tel" dir="ltr" placeholder="01xxxxxxxxx" value="{{ old('phone') }}">
          </div>
          <div class="field">
            <label for="password">الباسورد</label>
            <input id="password" name="password" type="password" required autocomplete="new-password">
          </div>
          <div class="field">
            <label for="password_confirmation">تأكيد الباسورد</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
          </div>
          <button class="btn btn--primary btn--block" type="submit">اعمل الحساب</button>
        </form>

        <p class="form__note" style="margin-top:1rem">عندك حساب؟ <a href="{{ route('login') }}">ادخل</a>.</p>
      </div>
    </div>
  </section>
@endsection
