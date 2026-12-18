@extends('layouts.app')

@section('title', 'دخول — '.config('brand.name'))

@section('content')
  <section class="section">
    <div class="wrap" style="max-width:520px">
      <div class="card" style="padding:clamp(20px,3vw,32px)">
        <h1 style="font-size:1.4rem">دخول</h1>
        <p class="card__text" style="margin-bottom:1.2rem">ادخل بالإيميل والباسورد.</p>

        @if ($errors->any())
          <div class="card" style="border-color:#ff6b6b;margin-bottom:1rem">
            <ul style="margin:0;padding-inline-start:1.2rem">
              @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
          </div>
        @endif

        <form class="form" method="POST" action="{{ route('login.store') }}">
          @csrf
          <div class="field">
            <label for="email">الإيميل</label>
            <input id="email" name="email" type="email" required autocomplete="email" dir="ltr" value="{{ old('email') }}">
          </div>
          <div class="field">
            <label for="password">الباسورد</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
          </div>
          <div class="field">
            <label style="display:flex;gap:.5rem;align-items:center">
              <input type="checkbox" name="remember" value="1" style="width:auto"> فاكرني
            </label>
          </div>
          <button class="btn btn--primary btn--block" type="submit">دخول</button>
        </form>

        <p class="form__note" style="margin-top:1rem">مفيش حساب؟ <a href="{{ route('register') }}">اعمل حساب</a>.</p>
      </div>
    </div>
  </section>
@endsection
