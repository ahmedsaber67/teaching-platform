@extends('layouts.app')

@section('title', $lesson->title.' — '.$course->title)

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('courses.index') }}">الكورسات</a><span>/</span>
        <a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a><span>/</span>
        <span>{{ $lesson->code ?? $lesson->title }}</span>
      </nav>
      <p class="eyebrow">{{ $course->title }}</p>
      <h1 class="page-hero__title">{{ $lesson->code ? $lesson->code.' — ' : '' }}{{ $lesson->title }}</h1>
      @if ($lesson->summary)
        <p class="lead page-hero__lead">{{ $lesson->summary }}</p>
      @endif
    </div>
  </section>

  <section class="section">
    <div class="wrap">
      @if ($lesson->video_url)
        <div class="card" style="padding:0;overflow:hidden">
          <div style="aspect-ratio:16/9;background:#040807">
            <iframe src="{{ $lesson->video_url }}" title="{{ $lesson->title }}" style="width:100%;height:100%;border:0" allowfullscreen></iframe>
          </div>
        </div>
      @else
        <div class="card">
          <span class="card__index">VIDEO</span>
          <h3>فيديو الحصة لسه مش مرفوع</h3>
          <p class="card__text">
            مكان الفيديو جاهز في الصفحة. لما الحصة تتسجل، الرابط بيتحط في خانة <span dir="ltr">video_url</span> من لوحة التحكم
            ويظهر هنا على طول — ويُفضّل رابط موقّع قصير المدة مش ملف MP4 مفتوح.
          </p>
        </div>
      @endif

      @if ($lesson->materials->isNotEmpty())
        <h2 style="margin-top:2rem">مواد الحصة</h2>
        <div class="rows">
          @foreach ($lesson->materials as $material)
            @include('partials.material-row', ['material' => $material])
          @endforeach
        </div>
      @endif

      <p style="margin-top:2rem">
        <a class="btn btn--ghost btn--sm" href="{{ route('courses.show', $course) }}">رجوع للكورس</a>
      </p>
    </div>
  </section>

@endsection
