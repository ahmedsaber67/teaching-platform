@extends('layouts.app')

@section('title', 'عني — '.config('brand.name'))

@section('content')

  <section class="page-hero">
    <div class="wrap">
      <nav class="crumbs" aria-label="مسار التنقل">
        <a href="{{ route('home') }}">الرئيسية</a><span>/</span><span>عني</span>
      </nav>
      <p class="eyebrow">about</p>
      <h1 class="page-hero__title">مين بيشرح</h1>
      <p class="lead page-hero__lead">مدرس ICT، وبرمجة وذكاء اصطناعي — ودرّست في الفصل وفي الكورسات، والاتنين بيغذّوا بعض.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap grid grid--2" style="align-items:start;gap:clamp(24px,4vw,56px)">
      <div class="card" style="padding:0;overflow:hidden">
        <div style="aspect-ratio:4/5;background:
          radial-gradient(320px 220px at 70% 20%, rgba(23,232,138,.22), transparent 70%),
          repeating-linear-gradient(45deg, rgba(23,232,138,.05) 0 2px, transparent 2px 12px),
          #061009;display:grid;place-items:center;border-bottom:1px solid var(--line-soft)">
          <div class="center">
            <div class="logo__mark" style="width:88px;height:88px;font-size:1.4rem;border-radius:20px;margin:0 auto 1rem">{{ config('brand.mark') }}</div>
            <p class="mono muted" style="font-size:.75rem;letter-spacing:.14em;margin:0">PLACEHOLDER PHOTO</p>
          </div>
        </div>
        <div style="padding:1.2rem">
          <p class="row__title" style="margin:0">[اسم المدرس]</p>
          <p class="row__meta" style="margin:.3rem 0 0">ICT · IGCSE · BACCALAUREATE</p>
        </div>
      </div>

      <div class="prose">
        <h2>الطريقة</h2>
        <p>
          بدرّس ICT في المدرسة، وبدرّس برمجة وذكاء اصطناعي في الكورسات. الفرق بين الاتنين إن
          المدرسة محتاجة درجات، والكورس محتاج مهارة — فبستخدم الاتنين: فهم الأول، وبعدين درجة.
        </p>
        <p>
          كل حصة ليها هدف واحد مكتوب، وبتقيسه في الآخر. لو الطالب مش قادر يعمل الحاجة بنفسه
          بعد الحصة، يبقى الحصة محتاجة تتعاد بطريقة تانية — مش الطالب.
        </p>

        <h2>الخلفية</h2>
        <ul>
          <li>مدرس ICT — المرحلة الإعدادية والثانوية (الصفوف 7 لـ 11).</li>
          <li>بكالوريا — Programming &amp; Artificial Intelligence.</li>
          <li>كورس Data Structures with C++ (Linked Lists وما بعدها).</li>
          <li>خلفية تطوير ويب (Backend · Laravel · APIs · MySQL).</li>
        </ul>

        <h2>إيه اللي بتوقعه مني</h2>
        <ul class="objectives">
          <li>شرح من غير حفظ — كل سطر كود بنعرف وظيفته.</li>
          <li>شيت في الحصة، مش واجب في البيت.</li>
          <li>متابعة على واتساب لو وقفت في حاجة.</li>
        </ul>

        <div class="row__action" style="margin-top:1.6rem">
          <a class="btn btn--primary" href="{{ route('free-class.show') }}">احضر حصة مجانية</a>
          <a class="btn btn--ghost" href="{{ route('contact.show') }}">تواصل</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--soft section--line">
    <div class="wrap grid grid--3">
      <div class="card center">
        <p class="mono" style="font-size:2rem;margin:0;color:var(--green)"><span data-count="3">3</span></p>
        <p class="card__text">مسارات تدريس</p>
      </div>
      <div class="card center">
        <p class="mono" style="font-size:2rem;margin:0;color:var(--green)"><span data-count="14">14</span></p>
        <p class="card__text">حصة في Part 1 لوحدها</p>
      </div>
      <div class="card center">
        <p class="mono" style="font-size:2rem;margin:0;color:var(--green)"><span data-count="5">5</span></p>
        <p class="card__text">صفوف من 7 لـ 11</p>
      </div>
    </div>
  </section>

@endsection
