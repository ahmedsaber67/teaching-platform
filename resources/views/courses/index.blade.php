@extends('layouts.app')

@section('title', 'الكورسات — '.config('brand.name'))

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>الكورسات</span>
      </nav>
      <p class="eyebrow">courses</p>
      <h1 class="page-hero__title">الكورسات</h1>
      <p class="lead page-hero__lead">
        مسارين أساسيين ومسار مدرسي. كل كورس مقسّم حصص، وكل حصة ليها هدف وشيت وكويز.
        اللي مكتوب عليه «قريبًا» لسه بيتحضّر، وسعره هيتعلن مع أول حصة.
      </p>
      <div class="page-hero__tags">
        <span class="badge">3 مسارات</span>
        <span class="badge badge--muted">حصص أونلاين + تسجيل</span>
        <span class="badge badge--muted">شيت بعد كل حصة</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap">
      <div class="chips" role="group" aria-label="فلترة الكورسات">
        <a class="chip @if (! $track) is-active @endif" href="{{ route('courses.index') }}" aria-pressed="{{ $track ? 'false' : 'true' }}">الكل</a>
        @foreach (\App\Models\Course::TRACKS as $key => $label)
          <a class="chip @if ($track === $key) is-active @endif" href="{{ route('courses.index', ['track' => $key]) }}" aria-pressed="{{ $track === $key ? 'true' : 'false' }}">{{ $label }}</a>
        @endforeach
      </div>

      <div class="grid grid--3">
        @forelse ($courses as $course)
          @include('partials.course-card', ['course' => $course])
        @empty
          <p class="muted center">مفيش كورسات في المسار ده لسه.</p>
        @endforelse
      </div>
    </div>
  </section>

  <section class="section section--soft section--line">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">enrollment</p>
        <h2>إزاي تحجز</h2>
        <p class="lead">الحجز أونلاين بالكارت، أو تحويل على إنستاباي أو محفظة موبايل وحد يفعّل الاشتراك.</p>
      </div>
      <div class="grid grid--3 steps">
        <div class="step">
          <h3>اختار الكورس</h3>
          <p class="card__text">افتح صفحة الكورس واختار الباقة: شهري أو دفعة واحدة.</p>
        </div>
        <div class="step">
          <h3>احضر كلاس مجاني</h3>
          <p class="card__text">حصة كاملة عشان تشوف الطريقة قبل أي فلوس.</p>
        </div>
        <div class="step">
          <h3>ادفع وابدأ</h3>
          <p class="card__text">بعد تأكيد الدفع الاشتراك بيتفعّل، وتلاقي الحصص والمواد في حسابك.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--tight">
    <div class="wrap">
      <div class="band">
        <div>
          <h2>مش متأكد تبدأ بإيه؟</h2>
          <p>احضر الكلاس المجاني، وفي آخر الحصة نحدد مع بعض المسار والمستوى المناسب.</p>
        </div>
        <div class="band__actions">
          <a class="btn btn--primary" href="{{ route('free-class.show') }}">احجز كلاس مجاني</a>
          <a class="btn btn--ghost" data-brand-wa href="{{ config('brand.whatsapp') }}">كلمني واتساب</a>
        </div>
      </div>
    </div>
  </section>

@endsection
