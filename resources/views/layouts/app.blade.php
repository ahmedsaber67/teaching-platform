<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', config('brand.name').' — '.config('brand.tagline'))</title>
<meta name="description" content="@yield('meta_description', 'دروس ICT للمرحلة المدرسية، وIGCSE ICT، وبكالوريا Programming & AI — شرح مبني على الفهم، شيتات، وتطبيق عملي بعد كل حصة.')">
<link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>
<body>
<a class="skip-link" href="#main">تخطَّ إلى المحتوى</a>

@include('partials.header')

<main id="main">

  @if (session('status'))
    <div class="wrap" style="padding-top:1rem">
      <div class="card" style="border-color:var(--line)">
        <p class="card__text" style="margin:0">{{ session('status') }}</p>
      </div>
    </div>
  @endif

  @yield('content')

</main>

@include('partials.footer')

<script>
window.BRAND = {
  name: @json(config('brand.name')),
  mark: @json(config('brand.mark')),
  tagline: @json(config('brand.tagline')),
  latin: @json(config('brand.latin')),
  whatsapp: @json(config('brand.whatsapp')),
  whatsappLabel: @json(config('brand.whatsapp_label')),
  email: @json(config('brand.email')),
  instagram: @json(config('brand.instagram')),
  youtube: @json(config('brand.youtube')),
  facebook: @json(config('brand.facebook')),
  primaryCta: @json(route('free-class.show'))
};
</script>
<script src="{{ asset('assets/js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
