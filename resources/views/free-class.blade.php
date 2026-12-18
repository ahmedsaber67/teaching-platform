@extends('layouts.app')

@section('title', 'كلاس مجاني — '.config('brand.name'))

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>الكلاس المجاني</span>
      </nav>
      <p class="eyebrow">free class</p>
      <h1 class="page-hero__title">كلاس مجاني، حصة كاملة</h1>
      <p class="lead page-hero__lead">
        مش إعلان ولا نص ساعة تعريف. حصة كاملة بشرح وشيت وتطبيق، عشان تحكم على الطريقة بنفسك.
      </p>
    </div>
  </section>

  <section class="section">
    <div class="wrap grid grid--2" style="align-items:start;gap:clamp(24px,4vw,56px)">
      <div class="prose">
        <h2>هتعمل إيه في الحصة</h2>
        <ul class="objectives">
          <li>نحدد مستواك في دقيقتين بسؤالين.</li>
          <li>شرح درس كامل من المنهج اللي مختاره.</li>
          <li>شيت بنحله مع بعض في الحصة.</li>
          <li>كويز قصير في الآخر، وإجاباته.</li>
        </ul>

        <h2>قبل ما تحجز</h2>
        <div class="acc">
          <details open>
            <summary><span class="acc__idx">01</span> الحصة كام؟</summary>
            <div class="acc__body"><p>60 لـ 70 دقيقة، على Zoom أو Google Meet، والرابط بيوصلك على واتساب.</p></div>
          </details>
          <details>
            <summary><span class="acc__idx">02</span> محتاج أجهز حاجة؟</summary>
            <div class="acc__body"><p>ورقة وقلم، وكمبيوتر لو المسار عملي. مفيش أي تحميلات مطلوبة قبل الحصة.</p></div>
          </details>
          <details>
            <summary><span class="acc__idx">03</span> الحصة المجانية مرة واحدة بس؟</summary>
            <div class="acc__body"><p>مرة واحدة لكل طالب في كل مسار، عشان الكل ياخد فرصته.</p></div>
          </details>
        </div>
      </div>

      <div class="card" style="padding:clamp(20px,3vw,32px);border-color:var(--line);background:linear-gradient(170deg, rgba(23,232,138,.08), rgba(255,255,255,.012))">
        <h2 style="font-size:1.3rem">احجز مكانك</h2>
        <p class="card__text" style="margin-bottom:1.2rem">املا البيانات وبترجع لك رسالة على واتساب بميعاد الحصة.</p>

        @if ($errors->any())
          <div class="card" style="border-color:#ff6b6b;margin-bottom:1rem">
            <ul style="margin:0;padding-inline-start:1.2rem">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form class="form" method="POST" action="{{ route('free-class.store') }}">
          @csrf
          <div class="field">
            <label for="fc-name">الاسم</label>
            <input id="fc-name" name="name" type="text" required placeholder="اسمك الثلاثي" value="{{ old('name') }}">
          </div>
          <div class="field">
            <label for="fc-phone">رقم الموبايل / واتساب</label>
            <input id="fc-phone" name="phone" type="tel" required inputmode="tel" placeholder="01xxxxxxxxx" dir="ltr" value="{{ old('phone') }}">
          </div>
          <div class="field-row">
            <div class="field">
              <label for="fc-track">المسار</label>
              <select id="fc-track" name="track" required>
                <option value="">اختار</option>
                @foreach (['بكالوريا — Programming & AI', 'IGCSE ICT', 'ICT مدرسي'] as $track)
                  <option value="{{ $track }}" @selected(old('track') === $track)>{{ $track }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="fc-grade">الصف</label>
              <select id="fc-grade" name="grade" required>
                <option value="">اختار</option>
                @foreach (['الصف السابع', 'الصف الثامن', 'الصف التاسع', 'الصف العاشر', 'الصف الحادي عشر', 'تانية بكالوريا'] as $grade)
                  <option value="{{ $grade }}" @selected(old('grade') === $grade)>{{ $grade }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="field">
            <label for="fc-note">حاجة تحب أجهزها للحصة؟ <span class="hint">(اختياري)</span></label>
            <textarea id="fc-note" name="note" placeholder="مثال: عندي امتحان بعد أسبوعين وعايز أراجع الدروس الأخيرة">{{ old('note') }}</textarea>
          </div>
          <button class="btn btn--primary btn--block" type="submit">ابعث الطلب</button>
          <p class="form__note">الطلب بيوصل للإدارة على طول، والرد على واتساب.</p>
        </form>
      </div>
    </div>
  </section>

@endsection
