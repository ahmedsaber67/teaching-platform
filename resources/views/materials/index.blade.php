@extends('layouts.app')

@section('title', 'الباست بيبرز والمواد — '.config('brand.name'))

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>الباست بيبرز والمواد</span>
      </nav>
      <p class="eyebrow">materials</p>
      <h1 class="page-hero__title">الباست بيبرز والمواد</h1>
      <p class="lead page-hero__lead">
        باست بيبرز محلولة بالـ mark scheme، سلايدات الحصص، وشيتات. الفلترة بالمسار والنوع.
      </p>
      <div class="page-hero__tags">
        <span class="badge">2016 → 2026</span>
        <span class="badge badge--muted">Mark schemes</span>
        <span class="badge badge--muted">تحديث مستمر</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap">
      <div class="chips" role="group" aria-label="فلترة المواد">
        <a class="chip @if (! $track && ! $type) is-active @endif" href="{{ route('materials.index') }}" aria-pressed="{{ ! $track && ! $type ? 'true' : 'false' }}">الكل</a>
        @foreach (['igcse' => 'IGCSE', 'baccalaureate' => 'بكالوريا', 'school' => 'مدرسي'] as $key => $label)
          <a class="chip @if ($track === $key) is-active @endif" href="{{ route('materials.index', ['track' => $key]) }}" aria-pressed="{{ $track === $key ? 'true' : 'false' }}">{{ $label }}</a>
        @endforeach
        @foreach (['paper' => 'Past papers', 'worksheet' => 'شيتات', 'slides' => 'سلايدات', 'quiz' => 'كويزات'] as $key => $label)
          <a class="chip @if ($type === $key) is-active @endif" href="{{ route('materials.index', ['type' => $key]) }}" aria-pressed="{{ $type === $key ? 'true' : 'false' }}">{{ $label }}</a>
        @endforeach
      </div>

      <div class="rows">
        @forelse ($materials as $material)
          @include('partials.material-row', ['material' => $material])
        @empty
          <p class="muted center">مفيش ملفات في التصنيف ده لسه.</p>
        @endforelse
      </div>

      <div class="band" style="margin-top:2.5rem">
        <div>
          <h2>محتاج ملف معيّن؟</h2>
          <p>ابعتلي اسم الورقة أو السنة، وببعتهولك على واتساب مع الـ mark scheme.</p>
        </div>
        <div class="band__actions">
          <a class="btn btn--primary" data-brand-wa href="{{ config('brand.whatsapp') }}">اطلب على واتساب</a>
        </div>
      </div>
    </div>
  </section>

@endsection
