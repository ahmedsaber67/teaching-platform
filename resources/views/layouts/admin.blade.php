<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'لوحة التحكم')</title>
<link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
<style>
  .admin-shell { display:grid; grid-template-columns: 240px 1fr; gap: 1.5rem; align-items:start; }
  .admin-nav { position: sticky; top: 90px; }
  .admin-nav a { display:block; padding:.55rem .8rem; border-radius:10px; color:var(--muted); }
  .admin-nav a:hover, .admin-nav a[aria-current="page"] { background: rgba(23,232,138,.09); color: var(--text); }
  .admin-table { width:100%; border-collapse: collapse; font-size:.9rem; }
  .admin-table th, .admin-table td { text-align:start; padding:.6rem .5rem; border-bottom:1px solid var(--line-soft); vertical-align: top; }
  .admin-table th { color: var(--muted); font-weight:500; font-family: var(--mono); font-size:.75rem; letter-spacing:.08em; }
  @media (max-width: 900px) { .admin-shell { grid-template-columns: 1fr; } .admin-nav { position: static; } }
</style>
</head>
<body>
<a class="skip-link" href="#admin-main">تخطَّ إلى المحتوى</a>

<header class="site-header">
  <div class="wrap site-header__inner">
    <a class="logo" href="{{ route('admin.dashboard') }}">
      <span class="logo__mark">{{ config('brand.mark') }}</span>
      <span class="logo__text">
        <span class="logo__name">Admin</span>
        <span class="logo__tag">{{ config('brand.name') }}</span>
      </span>
    </a>
    <nav class="nav" aria-label="تنقل الإدارة">
      <ul class="nav__list">
        <li><a class="nav__link" href="{{ route('home') }}">الموقع</a></li>
        <li><a class="nav__link" href="{{ route('dashboard') }}">حسابي</a></li>
        <li>
          <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button class="nav__link" type="submit" style="background:none;border:0;cursor:pointer;font:inherit;color:inherit">خروج</button>
          </form>
        </li>
      </ul>
    </nav>
  </div>
</header>

<main id="admin-main" class="section" style="padding-top:2rem">
  <div class="wrap admin-shell">
    <nav class="admin-nav card" style="padding:.8rem" aria-label="أقسام الإدارة">
      <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>نظرة عامة</a>
      <a href="{{ route('admin.courses.index') }}" @if (request()->routeIs('admin.courses.*')) aria-current="page" @endif>الكورسات</a>
      <a href="{{ route('admin.payments.index') }}" @if (request()->routeIs('admin.payments.*')) aria-current="page" @endif>المدفوعات</a>
      <a href="{{ route('admin.leads.index') }}" @if (request()->routeIs('admin.leads.*')) aria-current="page" @endif>الطلبات (Leads)</a>
      <a href="{{ route('admin.coupons.index') }}" @if (request()->routeIs('admin.coupons.*')) aria-current="page" @endif>الكوبونات</a>
    </nav>

    <div>
      @if (session('status'))
        <div class="card" style="border-color:var(--line);margin-bottom:1rem">
          <p class="card__text" style="margin:0">{{ session('status') }}</p>
        </div>
      @endif

      @if ($errors->any())
        <div class="card" style="border-color:#ff6b6b;margin-bottom:1rem">
          <ul style="margin:0;padding-inline-start:1.2rem">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </div>
  </div>
</main>

<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
