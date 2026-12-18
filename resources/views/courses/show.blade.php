@extends('layouts.app')

@section('title', $course->title.' — '.config('brand.name'))

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('home') }}">الرئيسية</a><span>/</span><a href="{{ route('courses.index') }}">الكورسات</a><span>/</span><span>{{ $course->title }}</span>
      </nav>
      <p class="eyebrow">{{ $course->track }} @if ($course->level) · {{ $course->level }} @endif</p>
      <h1 class="page-hero__title" style="max-width:30ch">{{ $course->title }}</h1>
      <p class="lead page-hero__lead">{{ $course->summary }}</p>
      <div class="page-hero__tags">
        <span class="badge">{{ $course->session_count ?: '—' }} حصة</span>
        <span class="badge">{{ $course->session_minutes }} دقيقة / حصة</span>
        <span class="badge badge--muted">أونلاين + تسجيل</span>
        <span class="badge badge--muted">شيتات PDF</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap detail">
      <div class="prose">
        <h2>الكورس ده عن إيه</h2>
        <p>{{ $course->description }}</p>

        @if (! empty($course->objectives))
          <ul class="objectives">
            @foreach ($course->objectives as $objective)
              <li>{{ $objective }}</li>
            @endforeach
          </ul>
        @endif

        @if ($course->lessons->isNotEmpty())
          <h2>المنهج — {{ $course->lessons->count() }} حصة</h2>
          <div class="acc">
            @foreach ($course->lessons as $index => $lesson)
              <details @if ($index === 0) open @endif>
                <summary>
                  <span class="acc__idx">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                  {{ $lesson->code ? $lesson->code.' — ' : '' }}{{ $lesson->title }}
                  @if ($lesson->isPreview())
                    <span class="badge badge--muted" style="margin-inline-start:.5rem">معاينة</span>
                  @endif
                </summary>
                <div class="acc__body">
                  <p>{{ $lesson->summary ?: 'الوصف هيتكتب مع تجهيز الحصة.' }}</p>
                  @if ($hasAccess || $lesson->isPreview())
                    <a class="btn btn--ghost btn--sm" href="{{ route('lessons.show', [$course, $lesson->slug]) }}">افتح الحصة</a>
                  @endif
                </div>
              </details>
            @endforeach
          </div>
        @endif

        @if ($preview)
          <h2>معاينة الدرس الأول</h2>
          <div class="card" style="background:linear-gradient(170deg, rgba(23,232,138,.09), rgba(255,255,255,.01));border-color:var(--line)">
            <span class="card__index">PREVIEW / {{ $preview->code }}</span>
            <h3>{{ $preview->title }}</h3>
            <p class="card__text" style="margin-bottom:1rem">{{ $preview->summary }}</p>
            <div class="row__action">
              <a class="btn btn--primary btn--sm" href="{{ route('lessons.show', [$course, $preview->slug]) }}">احضر المعاينة</a>
              <a class="btn btn--ghost btn--sm" href="{{ route('materials.index') }}">شوف المواد</a>
            </div>
          </div>
        @endif

        @if ($course->materials->isNotEmpty())
          <h2>المواد المرفقة</h2>
          <div class="rows">
            @foreach ($course->materials as $material)
              @include('partials.material-row', ['material' => $material])
            @endforeach
          </div>
        @endif

        <h2>أسئلة عن الكورس</h2>
        <div class="acc">
          <details open>
            <summary><span class="acc__idx">01</span> الحصص مباشرة ولا مسجلة؟</summary>
            <div class="acc__body"><p>مباشرة أونلاين، والتسجيل بيتبعت بعد الحصة لحد آخر الترم.</p></div>
          </details>
          <details>
            <summary><span class="acc__idx">02</span> فيه واجب؟</summary>
            <div class="acc__body"><p>شيت الحصة بيتحل مع بعض. الواجب الوحيد تمرين صغير اختياري عشان تثبّت الفكرة.</p></div>
          </details>
          <details>
            <summary><span class="acc__idx">03</span> إزاي الاشتراك بيتجدد؟</summary>
            <div class="acc__body"><p>الباقة الشهرية بتنتهي بعد 30 يوم وتقدر تجددها من حسابك. باقة الدفعة الواحدة بتفتح الكورس على طول.</p></div>
          </details>
        </div>
      </div>

      <aside class="detail__side">
        <div class="side-card">
          @if ($hasAccess)
            <span class="badge badge--solid">مشترك</span>
            <p class="side-card__price" style="margin-top:.8rem">الكورس مفتوح لك</p>
            <a class="btn btn--primary btn--block" href="{{ route('dashboard') }}">افتح من حسابي</a>
          @else
            <span class="badge {{ $course->isAvailable() ? 'badge--solid' : 'badge--muted' }}">{{ $course->isAvailable() ? 'متاح' : 'قريبًا' }}</span>

            @forelse ($course->plans as $plan)
              <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--line-soft)">
                <p class="side-card__price" style="margin:0">{{ number_format($plan->price(), 0) }} <small>ج.م · {{ $plan->billingLabel() }}</small></p>
                @if (auth()->check())
                  <a class="btn btn--primary btn--block" style="margin-top:.6rem" href="{{ route('checkout.show', $plan) }}">اشترك — {{ $plan->name }}</a>
                @else
                  <a class="btn btn--primary btn--block" style="margin-top:.6rem" href="{{ route('login') }}">سجّل دخول واشترك</a>
                @endif
              </div>
            @empty
              <p class="card__text" style="margin-top:.8rem">السعر هيتعلن مع أول حصة.</p>
            @endforelse
          @endif

          <ul class="side-list">
            <li>{{ $course->session_count ?: '—' }} حصة مباشرة + التسجيلات</li>
            <li>سلايدات وشيتات وكويزات</li>
            <li>متابعة على واتساب</li>
          </ul>

          <a class="btn btn--ghost btn--block" style="margin-top:.6rem" data-brand-wa href="{{ config('brand.whatsapp') }}">اسأل على واتساب</a>
          <p class="form__note" style="margin-top:.9rem">الدفع بالكارت أونلاين، أو تحويل على إنستاباي/محفظة وتفعيل من الإدارة.</p>
        </div>

        <div class="side-card" style="background:rgba(255,255,255,.02)">
          <h4 style="font-size:.9rem;margin-bottom:.5rem">المستوى</h4>
          <p class="card__text" style="font-size:.86rem">{{ $course->level ?: 'كل المستويات' }} — {{ $course->trackLabel() }}.</p>
        </div>
      </aside>
    </div>
  </section>

@endsection
