@extends('layouts.app')

@section('title', 'حسابي — '.config('brand.name'))

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <p class="eyebrow">my account</p>
      <h1 class="page-hero__title">أهلاً {{ auth()->user()->name }}</h1>
      <p class="lead page-hero__lead">كورساتك واشتراكاتك ومدفوعاتك في مكان واحد.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap">
      <h2>كورساتي</h2>

      <div class="rows">
        @forelse ($subscriptions as $subscription)
          <div class="row">
            <div class="row__icon">{{ $subscription->course->code ?? 'CRS' }}</div>
            <div>
              <p class="row__title">{{ $subscription->course->title }}</p>
              <p class="row__meta">
                {{ $subscription->plan->name }}
                · {{ $subscription->statusLabel() }}
                @if ($subscription->plan->isMonthly() && $subscription->ends_at)
                  · لحد {{ $subscription->ends_at->format('Y-m-d') }}
                @endif
              </p>
            </div>
            <div class="row__action">
              @if ($subscription->isActive())
                <a class="btn btn--primary btn--sm" href="{{ route('courses.show', $subscription->course) }}">افتح الكورس</a>
              @else
                <a class="btn btn--ghost btn--sm" href="{{ route('courses.show', $subscription->course) }}">جدّد</a>
              @endif
            </div>
          </div>
        @empty
          <p class="muted">مفيش اشتراكات لسه. <a href="{{ route('courses.index') }}">شوف الكورسات</a>.</p>
        @endforelse
      </div>

      <h2 style="margin-top:2.5rem">آخر المدفوعات</h2>
      <div class="rows">
        @forelse ($payments as $payment)
          <div class="row">
            <div class="row__icon">{{ strtoupper($payment->gateway) }}</div>
            <div>
              <p class="row__title">{{ $payment->plan->course->title ?? '—' }} — {{ $payment->amountLabel() }}</p>
              <p class="row__meta">{{ $payment->created_at->format('Y-m-d H:i') }} · {{ $payment->status }}</p>
            </div>
            <div class="row__action">
              @if ($payment->isPaid())
                <span class="badge badge--solid">مدفوع</span>
              @else
                <span class="badge badge--muted">بانتظار الدفع</span>
              @endif
            </div>
          </div>
        @empty
          <p class="muted">مفيش مدفوعات.</p>
        @endforelse
      </div>
    </div>
  </section>

@endsection
