@extends('layouts.app')

@section('title', config('brand.name').' — '.config('brand.tagline'))

@section('content')

  <section class="hero">
    <canvas class="hero__field" data-hero-field aria-hidden="true"></canvas>
    <div class="hero__glow" aria-hidden="true"></div>
    <div class="hero__vignette" aria-hidden="true"></div>
    <div class="wrap hero__inner">
      <div>
        <p class="eyebrow" data-brand-latin>{{ config('brand.latin') }}</p>
        <h1 class="hero__title">كود، منطق،<br>و<em>نتيجة تبان في الدرجات.</em></h1>
        <p class="hero__lead">
          دروس ICT للمرحلة المدرسية، وIGCSE ICT، وبكالوريا Programming &amp; AI.
          شرح مبني على الفهم، شيت وتطبيق عملي بعد كل حصة، ومتابعة لحد ما الشغل يشتغل فعلًا.
        </p>
        <div class="hero__actions">
          <a class="btn btn--primary" data-brand-cta href="{{ route('free-class.show') }}">احجز كلاس مجاني</a>
          <a class="btn btn--ghost" href="{{ route('courses.index') }}">شوف الكورسات</a>
        </div>
        <dl class="hero__stats">
          <div class="hero__stat">
            <dt>tracks</dt>
            <dd><span data-count="3">3</span></dd>
          </div>
          <div class="hero__stat">
            <dt>sessions</dt>
            <dd><span data-count="14">14</span></dd>
          </div>
          <div class="hero__stat">
            <dt>grades</dt>
            <dd dir="ltr"><span data-count="11" data-prefix="7–">7–11</span></dd>
          </div>
        </dl>
      </div>

      <div class="term" aria-hidden="true">
        <div class="term__bar">
          <span class="term__dots"><i></i><i></i><i></i></span>
          <span class="term__title">~/academy — zsh</span>
        </div>
        <div class="term__body">
          <p class="term__line" data-type>whoami</p>
          <p class="term__line term__line--out" data-type>ict teacher · igcse · baccalaureate</p>
          <p class="term__line" data-type>ls ./courses</p>
          <p class="term__line term__line--out" data-type>baccalaureate-ai/  igcse-ict/  school-ict/</p>
          <p class="term__line" data-type>git commit -m "lesson 01 ready"</p>
          <p class="term__line term__line--out" data-type>[main 4f2a1c] 12 files changed, 640 insertions(+)</p>
          <p class="term__line"><span class="term__caret"></span></p>
        </div>
      </div>
    </div>
  </section>

  <div class="ticker" aria-hidden="true">
    <div class="ticker__track">
      <span class="ticker__item">HTML · CSS · JS</span>
      <span class="ticker__item">Python</span>
      <span class="ticker__item">Arduino</span>
      <span class="ticker__item">Algorithms</span>
      <span class="ticker__item">IGCSE 0417</span>
      <span class="ticker__item">Baccalaureate · AI</span>
      <span class="ticker__item">Past Papers</span>
      <span class="ticker__item">Mark Schemes</span>
      <span class="ticker__item">HTML · CSS · JS</span>
      <span class="ticker__item">Python</span>
      <span class="ticker__item">Arduino</span>
      <span class="ticker__item">Algorithms</span>
      <span class="ticker__item">IGCSE 0417</span>
      <span class="ticker__item">Baccalaureate · AI</span>
      <span class="ticker__item">Past Papers</span>
      <span class="ticker__item">Mark Schemes</span>
    </div>
  </div>

  <section class="section" id="tracks">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">tracks</p>
        <h2>مسارين، كل واحد ليه طريقه</h2>
        <p class="lead">المنهج مختلف والجمهور مختلف، فالشرح والمواد والمتابعة كل واحد فيهم ماشي على نظامه.</p>
      </div>
      <div class="grid grid--2">
        <article class="card track-card">
          <div class="track-card__head">
            <span class="track-card__code">01 / BACCALAUREATE</span>
            <span class="badge"><span class="dot"></span>متاح</span>
          </div>
          <h3>بكالوريا — Programming &amp; AI</h3>
          <p class="card__text">منهج تانية بكالوريا كامل، مقسّم حصص واحدة لكل درس في الكتاب، بهدف واضح لكل حصة.</p>
          <ul>
            <li>شرح Lesson by lesson من الكتاب</li>
            <li>شيت في نص الحصة وشيت في آخرها</li>
            <li>كويز قصير + إجاباته بعد كل درس</li>
          </ul>
          <div class="track-card__foot">
            <a class="btn btn--ghost btn--sm" href="{{ route('courses.index', ['track' => 'baccalaureate']) }}">شوف المسار</a>
            <span class="mono muted" style="font-size:.78rem">Part 1 · 14 حصة</span>
          </div>
        </article>

        <article class="card track-card track-card--ig">
          <div class="track-card__head">
            <span class="track-card__code">02 / IGCSE</span>
            <span class="badge badge--muted">بيتبني</span>
          </div>
          <h3>IGCSE ICT</h3>
          <p class="card__text">Cambridge ICT (0417): النظري والعملي، والباست بيبرز محلولة بالـ mark scheme خطوة بخطوة.</p>
          <ul>
            <li>Theory + Practical في نفس الخطة</li>
            <li>Past papers من 2016 لحد 2026</li>
            <li>Mark scheme جنب كل إجابة</li>
          </ul>
          <div class="track-card__foot">
            <a class="btn btn--ghost btn--sm" href="{{ route('courses.index', ['track' => 'igcse']) }}">شوف المسار</a>
            <span class="mono muted" style="font-size:.78rem">0417 · قريبًا</span>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="section section--soft section--line">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">how it works</p>
        <h2>ثلاث خطوات وتبدأ</h2>
      </div>
      <div class="grid grid--3 steps">
        <div class="step">
          <h3>اختار المسار</h3>
          <p class="card__text">بكالوريا ولا IG، ومستواك إيه. لو مش متأكد، الكلاس المجاني بيحدد نقطة البداية.</p>
        </div>
        <div class="step">
          <h3>احضر كلاس مجاني</h3>
          <p class="card__text">حصة كاملة بشرح حقيقي وشيت، مش إعلان. تشوف الطريقة وتحكم بنفسك.</p>
        </div>
        <div class="step">
          <h3>امشي على الخطة</h3>
          <p class="card__text">جدول حصص، شيت بعد كل حصة، وكويزات قصيرة تقول لك إنت فين بالظبط.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="courses">
    <div class="wrap">
      <div class="section-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:1.5rem;max-width:none;flex-wrap:wrap">
        <div>
          <p class="eyebrow">courses</p>
          <h2>الكورسات المتاحة</h2>
        </div>
        <a class="btn btn--ghost btn--sm" href="{{ route('courses.index') }}">كل الكورسات</a>
      </div>
      <div class="grid grid--3">
        @foreach ($courses as $course)
          @include('partials.course-card', ['course' => $course])
        @endforeach
      </div>
    </div>
  </section>

  <section class="section section--soft section--line" id="materials">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">materials</p>
        <h2>الباست بيبرز والمواد</h2>
        <p class="lead">سلايدات الحصص، الشيتات، والباست بيبرز محلولة — كلها في مكان واحد.</p>
      </div>
      <div class="rows">
        @foreach ($materials as $material)
          @include('partials.material-row', ['material' => $material])
        @endforeach
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">why me</p>
        <h2>إيه اللي بيفرق في الحصة</h2>
      </div>
      <div class="grid grid--4">
        <div class="feature">
          <div class="feature__icon">{}</div>
          <div>
            <h3>شرح بالفهم</h3>
            <p>مش حفظ كود. كل سطر بنكتبه بنعرف هو بيعمل إيه وليه.</p>
          </div>
        </div>
        <div class="feature">
          <div class="feature__icon">//</div>
          <div>
            <h3>تطبيق في الحصة</h3>
            <p>الشيت مش واجب بيتصحح بعدين — بنحله مع بعض في نص الحصة.</p>
          </div>
        </div>
        <div class="feature">
          <div class="feature__icon">?</div>
          <div>
            <h3>كويزات قصيرة</h3>
            <p>كويز بعد كل درس يقول لك إنت فاهم فعلاً ولا محتاج ترجع لورا.</p>
          </div>
        </div>
        <div class="feature">
          <div class="feature__icon">@</div>
          <div>
            <h3>متابعة على واتساب</h3>
            <p>سؤال بره الحصة مش مشكلة. تبعت الكود وأنا بقراه معاك.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--tight">
    <div class="wrap">
      <div class="band">
        <div>
          <p class="eyebrow">free class</p>
          <h2>جرّب حصة كاملة مجانًا</h2>
          <p>ساعة شرح وشيت وتطبيق، من غير أي التزام. لو الطريقة عجبتك، نكمل؛ لو لأ، يبقى اتعلمت حاجة ببلاش.</p>
        </div>
        <div class="band__actions">
          <a class="btn btn--primary" data-brand-cta href="{{ route('free-class.show') }}">احجز مكانك</a>
          <a class="btn btn--ghost" data-brand-wa href="{{ config('brand.whatsapp') }}">كلمني واتساب</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section--line">
    <div class="wrap">
      <div class="section-head">
        <p class="eyebrow">faq</p>
        <h2>أسئلة بتتكرر</h2>
      </div>
      <div class="acc">
        <details open>
          <summary><span class="acc__idx">01</span> الحصص أونلاين ولا حضوري؟</summary>
          <div class="acc__body"><p>الاتنين. الحصص الأونلاين بتتسجل، والشيتات بتتبعت PDF بعد كل حصة عشان ترجع لها في أي وقت.</p></div>
        </details>
        <details>
          <summary><span class="acc__idx">02</span> محتاج أكون عارف برمجة قبلها؟</summary>
          <div class="acc__body"><p>لأ. البكالوريا وPython بيبدأوا من الصفر. لو داخل على IG، محتاج بس أساسيات استخدام الكمبيوتر.</p></div>
        </details>
        <details>
          <summary><span class="acc__idx">03</span> إزاي أدفع؟</summary>
          <div class="acc__body"><p>الدفع بالكارت أونلاين من صفحة الكورس، أو تحويل على إنستاباي/محفظة وحد يفعّل الاشتراك من لوحة التحكم.</p></div>
        </details>
        <details>
          <summary><span class="acc__idx">04</span> لو فاتتني حصة؟</summary>
          <div class="acc__body"><p>التسجيل بيتبعت لك، والشيت بيوصلك معاه. ولو فيه نقطة مش واضحة، بنراجعها في أول الحصة اللي بعدها.</p></div>
        </details>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  <script src="{{ asset('assets/js/hero.js') }}"></script>
@endpush
