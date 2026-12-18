<article class="card course-card js-course" data-tags="{{ $course->track }}">
  <div class="course-card__top">
    <span class="badge">{{ $course->code ?? strtoupper(substr($course->track, 0, 3)) }}</span>
    @if ($course->isAvailable())
      <span class="badge badge--solid">متاح</span>
    @else
      <span class="badge badge--muted">قريبًا</span>
    @endif
  </div>
  <h3>{{ $course->title }}</h3>
  <p class="course-card__desc">{{ $course->summary }}</p>
  <div class="course-card__meta">
    <span><b>{{ $course->session_count ?: '—' }}</b> حصة</span>
    <span><b>{{ $course->session_minutes }}</b> دقيقة</span>
  </div>
  <div class="course-card__foot">
    @if ($plan = $course->cheapestPlan())
      <span class="price">{{ number_format($plan->price(), 0) }} <small>ج.م · {{ $plan->billingLabel() }}</small></span>
    @else
      <span class="price">يُعلن <small>قريبًا</small></span>
    @endif
    @if ($course->isAvailable())
      <a class="btn btn--ghost btn--sm" href="{{ route('courses.show', $course) }}">التفاصيل</a>
    @else
      <a class="btn btn--ghost btn--sm" href="{{ route('free-class.show') }}">اعرف أول</a>
    @endif
  </div>
</article>
