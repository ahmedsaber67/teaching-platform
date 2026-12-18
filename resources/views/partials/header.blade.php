<header class="site-header">
  <div class="wrap site-header__inner">
    <a class="logo" href="{{ route('home') }}">
      <span class="logo__mark" data-brand-mark>{{ config('brand.mark') }}</span>
      <span class="logo__text">
        <span class="logo__name" data-brand-name>{{ config('brand.name') }}</span>
        <span class="logo__tag" data-brand-tagline>{{ config('brand.tagline') }}</span>
      </span>
    </a>
    <button class="nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="site-nav" aria-label="فتح القائمة">
      <span></span><span></span><span></span>
    </button>
    <nav class="nav" id="site-nav" data-nav-panel aria-label="التنقل الرئيسي">
      <ul class="nav__list">
        <li><a class="nav__link" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>الرئيسية</a></li>
        <li><a class="nav__link" href="{{ route('courses.index') }}" @if (request()->routeIs('courses.*')) aria-current="page" @endif>الكورسات</a></li>
        <li><a class="nav__link" href="{{ route('materials.index') }}" @if (request()->routeIs('materials.*')) aria-current="page" @endif>الباست بيبرز والمواد</a></li>
        <li><a class="nav__link" href="{{ route('free-class.show') }}" @if (request()->routeIs('free-class.*')) aria-current="page" @endif>الكلاس المجاني</a></li>
        <li><a class="nav__link" href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>عني</a></li>
        <li><a class="nav__link" href="{{ route('contact.show') }}" @if (request()->routeIs('contact.*')) aria-current="page" @endif>تواصل</a></li>

        @auth
          <li><a class="nav__link" href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>حسابي</a></li>
          @if (auth()->user()->isAdmin())
            <li><a class="nav__link" href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
          @endif
          <li>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
              @csrf
              <button class="nav__link" type="submit" style="background:none;border:0;cursor:pointer;font:inherit;color:inherit">خروج</button>
            </form>
          </li>
        @else
          <li><a class="nav__link" href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>دخول</a></li>
        @endauth

        <li class="mobile-cta"><a class="btn btn--primary btn--block" data-brand-cta href="{{ route('free-class.show') }}">احجز كلاس مجاني</a></li>
      </ul>
    </nav>
    <a class="btn btn--primary btn--sm header-cta" data-brand-cta href="{{ route('free-class.show') }}">احجز كلاس مجاني</a>
  </div>
</header>
