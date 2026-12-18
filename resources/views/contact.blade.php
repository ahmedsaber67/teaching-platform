@extends('layouts.app')

@section('title', 'تواصل — '.config('brand.name'))

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>تواصل</span>
      </nav>
      <p class="eyebrow">contact</p>
      <h1 class="page-hero__title">تواصل</h1>
      <p class="lead page-hero__lead">أسرع طريقة واتساب. لو بتحب الإيميل، اكتب التفاصيل وبترجع لك في نفس اليوم.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap grid grid--2" style="align-items:start;gap:clamp(24px,4vw,56px)">
      <div>
        <div class="rows">
          <div class="row">
            <div class="row__icon">WA</div>
            <div>
              <p class="row__title">واتساب</p>
              <p class="row__meta" data-brand-wa-label>{{ config('brand.whatsapp_label') }}</p>
            </div>
            <div class="row__action"><a class="btn btn--primary btn--sm" data-brand-wa href="{{ config('brand.whatsapp') }}">افتح</a></div>
          </div>
          <div class="row">
            <div class="row__icon">@</div>
            <div>
              <p class="row__title">إيميل</p>
              <p class="row__meta" data-brand-mail-label>{{ config('brand.email') }}</p>
            </div>
            <div class="row__action"><a class="btn btn--ghost btn--sm" data-brand-mail href="mailto:{{ config('brand.email') }}">ابعت</a></div>
          </div>
          <div class="row">
            <div class="row__icon">IG</div>
            <div>
              <p class="row__title">إنستجرام</p>
              <p class="row__meta">ملاحظات وملخصات قصيرة</p>
            </div>
            <div class="row__action"><a class="btn btn--ghost btn--sm" data-brand-ig href="{{ config('brand.instagram') }}">افتح</a></div>
          </div>
        </div>

        <h2 style="margin-top:2.2rem;font-size:1.2rem">مواعيد الرد</h2>
        <ul class="side-list">
          <li>السبت — الخميس: 4 العصر لـ 9 بالليل</li>
          <li>الجمعة: مغلق</li>
          <li>أيام الامتحانات: رسائل عاجلة على واتساب بس</li>
        </ul>
      </div>

      <div class="card" style="padding:clamp(20px,3vw,32px);border-color:var(--line)">
        <h2 style="font-size:1.3rem">ابعت رسالة</h2>

        @if ($errors->any())
          <div class="card" style="border-color:#ff6b6b;margin-bottom:1rem">
            <ul style="margin:0;padding-inline-start:1.2rem">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form class="form" method="POST" action="{{ route('contact.store') }}">
          @csrf
          <div class="field">
            <label for="ct-name">الاسم</label>
            <input id="ct-name" name="name" type="text" required placeholder="اسمك" value="{{ old('name') }}">
          </div>
          <div class="field">
            <label for="ct-phone">موبايل / واتساب</label>
            <input id="ct-phone" name="phone" type="tel" required inputmode="tel" placeholder="01xxxxxxxxx" dir="ltr" value="{{ old('phone') }}">
          </div>
          <div class="field">
            <label for="ct-msg">الرسالة</label>
            <textarea id="ct-msg" name="message" required placeholder="اكتب سؤالك أو المسار اللي مهتم بيه">{{ old('message') }}</textarea>
          </div>
          <button class="btn btn--primary btn--block" type="submit">ابعث</button>
        </form>
      </div>
    </div>
  </section>

@endsection
