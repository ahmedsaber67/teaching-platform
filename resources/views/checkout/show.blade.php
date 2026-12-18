@extends('layouts.app')

@section('title', 'الدفع — '.$plan->course->title)

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('courses.show', $plan->course) }}">{{ $plan->course->title }}</a><span>/</span><span>الدفع</span>
      </nav>
      <p class="eyebrow">checkout</p>
      <h1 class="page-hero__title">إتمام الاشتراك</h1>
      <p class="lead page-hero__lead">راجع الطلب قبل الدفع. التفعيل بيتم بعد تأكيد الدفع من بوابة الدفع.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap grid grid--2" style="align-items:start;gap:clamp(24px,4vw,56px)">
      <div class="card" style="padding:clamp(20px,3vw,32px)">
        <h2 style="font-size:1.3rem">الطلب</h2>

        <div class="rows" style="margin-top:1rem">
          <div class="row">
            <div class="row__icon">CRS</div>
            <div>
              <p class="row__title">{{ $plan->course->title }}</p>
              <p class="row__meta">{{ $plan->name }}@if ($plan->name !== $plan->billingLabel()) · {{ $plan->billingLabel() }}@endif</p>
            </div>
            <div class="row__action"><span class="mono">{{ number_format($plan->price(), 0) }} ج.م</span></div>
          </div>
          @if ($coupon)
            <div class="row">
              <div class="row__icon">%</div>
              <div>
                <p class="row__title">كوبون {{ $coupon->code }}</p>
                <p class="row__meta">{{ $coupon->type === 'percent' ? $coupon->value.'%' : number_format($coupon->value / 100, 0).' ج.م' }} خصم</p>
              </div>
              <div class="row__action"><span class="mono">-{{ number_format($coupon->discountFor($plan->price_cents) / 100, 0) }} ج.م</span></div>
            </div>
          @endif
        </div>

        <p class="side-card__price" style="margin-top:1.4rem">
          {{ number_format($amountCents / 100, 2) }} <small>{{ $plan->currency }} — الإجمالي</small>
        </p>

        <form class="form" method="POST" action="{{ route('checkout.store', $plan) }}" style="margin-top:1rem">
          @csrf
          <div class="field">
            <label for="coupon">كوبون خصم <span class="hint">(اختياري)</span></label>
            <input id="coupon" name="coupon" type="text" placeholder="WELCOME10" value="{{ request('coupon') }}" dir="ltr">
            @error('coupon') <p class="form__note" style="color:#ff8b8b">{{ $message }}</p> @enderror
          </div>
          <button class="btn btn--primary btn--block" type="submit">ادفع {{ number_format($amountCents / 100, 2) }} {{ $plan->currency }}</button>
        </form>

        <p class="form__note" style="margin-top:.9rem">
          الدفع بيتم على بوابة {{ $gateway->name() }}.
          @if (! $gateway->isConfigured())
            بوابة الدفع لسه مش متظبطة على السيرفر، فزر الدفع هيرجع برسالة واضحة بدل ما ياخد فلوس.
          @endif
        </p>
      </div>

      <div class="prose">
        <h2>إيه اللي بتاخده</h2>
        <ul class="objectives">
          <li>{{ $plan->course->session_count ?: '—' }} حصة + التسجيلات.</li>
          <li>سلايدات وشيتات وكويزات الكورس.</li>
          <li>متابعة على واتساب.</li>
          @if ($plan->isMonthly())
            <li>الباقة شهرية — بتتجدد كل 30 يوم.</li>
          @else
            <li>دفعة واحدة — الكورس بيفضل مفتوح من غير تجديد.</li>
          @endif
        </ul>

        @if (session('payment_error'))
          <div class="card" style="border-color:#ffb020">
            <p class="card__text" style="margin:0">{{ session('payment_error') }}</p>
            <p class="form__note" style="margin-top:.6rem">لو حابب تدفع تحويل على إنستاباي أو محفظة، ابعت على واتساب والإدارة بتفعّل الاشتراك.</p>
          </div>
        @endif
      </div>
    </div>
  </section>

@endsection
