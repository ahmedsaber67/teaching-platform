<footer class="site-footer">
  <div class="wrap">
    <div class="footer__grid">
      <div class="footer__brand">
        <a class="logo" href="{{ route('home') }}">
          <span class="logo__mark" data-brand-mark>{{ config('brand.mark') }}</span>
          <span class="logo__text">
            <span class="logo__name" data-brand-name>{{ config('brand.name') }}</span>
            <span class="logo__tag" data-brand-tagline>{{ config('brand.tagline') }}</span>
          </span>
        </a>
        <p>دروس ICT وIGCSE وبكالوريا Programming &amp; AI — شرح واضح، تطبيق عملي، ومتابعة.</p>
      </div>
      <div class="footer__col">
        <h4>الموقع</h4>
        <ul>
          <li><a href="{{ route('courses.index') }}">الكورسات</a></li>
          <li><a href="{{ route('materials.index') }}">الباست بيبرز والمواد</a></li>
          <li><a href="{{ route('free-class.show') }}">الكلاس المجاني</a></li>
          <li><a href="{{ route('about') }}">عني</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>المسارات</h4>
        <ul>
          <li><a href="{{ route('courses.index', ['track' => 'baccalaureate']) }}">بكالوريا — Programming &amp; AI</a></li>
          <li><a href="{{ route('courses.index', ['track' => 'igcse']) }}">IGCSE ICT (0417)</a></li>
          <li><a href="{{ route('courses.index', ['track' => 'school']) }}">ICT مدرسي (7–11)</a></li>
        </ul>
      </div>
      <div class="footer__col">
        <h4>تواصل</h4>
        <ul>
          <li><a data-brand-wa href="{{ config('brand.whatsapp') }}" data-brand-wa-label>{{ config('brand.whatsapp_label') }}</a></li>
          <li><a data-brand-mail href="mailto:{{ config('brand.email') }}" data-brand-mail-label>{{ config('brand.email') }}</a></li>
          <li><a data-brand-ig href="{{ config('brand.instagram') }}">إنستجرام</a></li>
          <li><a href="{{ route('contact.show') }}">صفحة التواصل</a></li>
        </ul>
      </div>
    </div>
    <div class="footer__bottom">
      <p>© <span data-year>{{ date('Y') }}</span> {{ config('brand.name') }} — كل الحقوق محفوظة.</p>
      <p>Laravel 12 · Blade · MySQL</p>
    </div>
  </div>
</footer>
