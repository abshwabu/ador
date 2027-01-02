<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
@php
  $themePrimary = $settings->color_primary ?: \App\Models\Setting::DEFAULT_COLORS['color_primary'];
  $themeSecondary = $settings->color_secondary ?: \App\Models\Setting::DEFAULT_COLORS['color_secondary'];
  $themeSurface = $settings->color_surface ?: \App\Models\Setting::DEFAULT_COLORS['color_surface'];
  $themeAccent = $settings->color_accent ?: \App\Models\Setting::DEFAULT_COLORS['color_accent'];
  $themeAccentSec = $settings->color_accent_secondary ?: \App\Models\Setting::DEFAULT_COLORS['color_accent_secondary'];
  $themeHighlight = $settings->color_highlight ?: \App\Models\Setting::DEFAULT_COLORS['color_highlight'];
  $themeLightBg = $settings->color_light_bg ?: \App\Models\Setting::DEFAULT_COLORS['color_light_bg'];
  $themeLightText = $settings->color_light_text ?: \App\Models\Setting::DEFAULT_COLORS['color_light_text'];
@endphp
<meta name="theme-color" content="{{ $themePrimary }}">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="description" content="@yield('meta_description', $settings->meta_description ?? 'Adorn Trading PLC — Global wholesale furnishing, interior finishing, procurement and project support in Addis Ababa, Ethiopia.')">
<title>@yield('title', $settings->meta_title ?? 'Adorn Trading PLC | Design. Source. Deliver.')</title>

<link rel="canonical" href="{{ url()->current() }}">

@if(!empty($settings->google_site_verification))
<meta name="google-site-verification" content="{{ $settings->google_site_verification }}">
@endif

<!-- Favicons & Brand Marks -->
<link rel="icon" type="image/x-icon" href="{{ $settings->favicon ? $resolveImage($settings->favicon) : asset('favicon.ico') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

<!-- Social & Open Graph Meta Tags -->
<meta property="og:site_name" content="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="@yield('title', $settings->meta_title ?? 'Adorn Trading PLC | Design. Source. Deliver.')">
<meta property="og:description" content="@yield('meta_description', $settings->meta_description ?? 'Adorn Trading PLC — Global wholesale furnishing, interior finishing, procurement and project support in Addis Ababa, Ethiopia.')">
<meta property="og:image" content="{{ asset('images/logo.png', true) }}">
<meta property="og:image:alt" content="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', $settings->meta_title ?? 'Adorn Trading PLC | Design. Source. Deliver.')">
<meta name="twitter:description" content="@yield('meta_description', $settings->meta_description ?? 'Adorn Trading PLC — Global wholesale furnishing, interior finishing, procurement and project support in Addis Ababa, Ethiopia.')">
<meta name="twitter:image" content="{{ asset('images/logo.png', true) }}">

<!-- Schema.org Structured Data (JSON-LD) -->
<script type="application/ld+json">
{!! json_encode([
  '@' . 'context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => ['LocalBusiness', 'Organization'],
      '@id' => url('/') . '/#organization',
      'name' => $settings->company_name ?? 'Adorn Trading PLC',
      'alternateName' => [
        'Adorn Trading',
        'Adorn Trading PLC Addis Ababa',
        'Adorn Interior Finishing',
        'Adorn Ethiopia',
      ],
      'url' => url('/'),
      'logo' => [
        '@type' => 'ImageObject',
        'url' => asset('images/logo.png', true),
      ],
      'image' => asset('images/hero.jpg', true),
      'description' => $settings->meta_description ?? 'Adorn Trading PLC brings premium interior finishing, furnishing and building-material solutions to Ethiopia through local project expertise and trusted global sourcing partnerships.',
      'telephone' => $settings->contact_phone ?? '',
      'email' => $settings->contact_email ?? 'info@adorntrading.com',
      'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Addis Ababa',
        'addressRegion' => 'Addis Ababa',
        'addressCountry' => 'ET',
      ],
      'areaServed' => [
        '@type' => 'Country',
        'name' => 'Ethiopia',
      ],
      'priceRange' => '$$$',
    ],
    [
      '@type' => 'WebSite',
      '@id' => url('/') . '/#website',
      'url' => url('/'),
      'name' => $settings->company_name ?? 'Adorn Trading PLC',
      'description' => $settings->tagline ?? 'Design. Source. Deliver.',
      'publisher' => [
        '@id' => url('/') . '/#organization',
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!}
</script>

<!-- Typography: Montserrat Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/adorn-boloni.css') }}?v=7">
<style id="adorn-brand-theme">
  :root {
    --bg-dark: {{ $themePrimary }};
    --bg-footer: {{ $themeSecondary }};
    --bg-banner: {{ $themeSecondary }};
    --bg-surface: {{ $themeSurface }};
    --bg-taupe: {{ $themeSurface }};
    --bg-light: {{ $themeLightBg }};
    --gold-champagne: {{ $themeAccent }};
    --gold-sand: {{ $themeAccent }};
    --gold-warm: {{ $themeAccentSec }};
    --gold-tan: {{ $themeAccentSec }};
    --gold-bullet: {{ $themeAccent }};
    --gold-grad-start: {{ $themeAccent }};
    --gold-grad-end: {{ $themeHighlight }};
    --gold-btn-top: {{ $themeAccent }};
    --gold-btn-bot: {{ $themeHighlight }};
    --brand-highlight: {{ $themeHighlight }};
    --text-black: {{ $themeLightText }};
    --text-dark: {{ $themeLightText }};
  }
</style>
@stack('styles')
</head>
<body class="@yield('body_class')">

@php
  $firstProdImg = ($navProducts ?? collect())->first()?->image
    ? $resolveImage($navProducts->first()->image, 'images/products/kitchen-cabinets.jpg')
    : asset('images/products/kitchen-cabinets.jpg');
  $firstProjImg = ($navProjects ?? collect())->first()?->cover_image
    ? $resolveImage($navProjects->first()->cover_image, 'images/hero.jpg')
    : asset('images/hero.jpg');
  $firstGalleryImg = ($navGalleryItems ?? collect())->first()?->image
    ? $resolveImage($navGalleryItems->first()->image, 'images/gallery-1.jpg')
    : asset('images/gallery-1.jpg');
@endphp

<header class="Header">
  <div class="pad60">
    <a class="logo" href="{{ route('home') }}">
      <img src="{{ $resolveImage($settings->logo, 'images/logo.png') }}" alt="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
      <span class="logo-text">
        <span class="logo-brand">{{ $settings->company_name ?? 'Adorn Trading PLC' }}</span>
        <span class="logo-sub">{{ $settings->tagline ?? 'Design. Source. Deliver.' }}</span>
      </span>
    </a>

    <div class="right-box">
      <nav aria-label="Primary Navigation">
        <ul>
          <!-- 1. Products (Left links, Right preview image) -->
          <li class="{{ request()->routeIs('products.*') ? 'current' : '' }}">
            <span>
              <a href="{{ route('products.index') }}">Products</a>
              <i class="arr" aria-hidden="true"></i>
            </span>
            <div class="NavPull">
              <div class="inner">
                <div class="Navtab">
                  <dl>
                    <dd>
                      <a href="{{ route('products.index') }}" data-preview="{{ $firstProdImg }}" data-caption="All Collections">
                        All Collections<i></i>
                      </a>
                    </dd>
                    @foreach(($navProducts ?? collect()) as $navProduct)
                      @php $navProdImgUrl = $resolveImage($navProduct->image, 'images/products/kitchen-cabinets.jpg'); @endphp
                      <dd>
                        <a href="{{ route('products.show', $navProduct) }}" data-preview="{{ $navProdImgUrl }}" data-caption="{{ $navProduct->title }}">
                          {{ $navProduct->title }}
                        </a>
                      </dd>
                    @endforeach
                  </dl>
                </div>
                <div class="Imgtab">
                  <div class="img-frame">
                    <img src="{{ $firstProdImg }}" alt="Products Showcase">
                  </div>
                  <div class="img-caption">{{ ($navProducts ?? collect())->first()?->title ?? 'Product Portfolio' }}</div>
                </div>
              </div>
            </div>
          </li>

          <!-- 2. Solutions (Left links with nested .sub, Right preview image) -->
          <li class="{{ request()->routeIs('solutions.index', 'showroom.index') ? 'current' : '' }}">
            <span>
              <a href="{{ route('solutions.index') }}">Solutions</a>
              <i class="arr" aria-hidden="true"></i>
            </span>
            <div class="NavPull">
              <div class="inner">
                <div class="Navtab">
                  <dl>
                    <dd>
                      <a href="{{ route('solutions.index') }}" data-preview="{{ $resolveImage($settings->solutions_bg_image, 'images/solutions.jpg') }}" data-caption="Whole-Home Solutions">
                        Whole-Home Solutions<i></i>
                      </a>
                      @if(($navServices ?? collect())->isNotEmpty())
                        <dl class="sub">
                          @foreach($navServices as $navService)
                            <dd><a href="{{ route('solutions.index') }}#service-{{ $navService->id }}">{{ $navService->title }}</a></dd>
                          @endforeach
                        </dl>
                      @endif
                    </dd>
                    <dd>
                      <a href="{{ route('showroom.index') }}" data-preview="{{ $firstGalleryImg }}" data-caption="Showroom & Gallery">
                        Showroom &amp; Gallery<i></i>
                      </a>
                      @if(($navGalleryItems ?? collect())->isNotEmpty())
                        <dl class="sub">
                          @foreach($navGalleryItems as $navGal)
                            <dd><a href="{{ route('showroom.index') }}#gallery-{{ $navGal->id }}" data-preview="{{ $resolveImage($navGal->image, 'images/gallery-1.jpg') }}" data-caption="{{ $navGal->title }}">{{ $navGal->title }}</a></dd>
                          @endforeach
                        </dl>
                      @endif
                    </dd>
                    <dd>
                      <a href="{{ route('process.index') }}" data-preview="{{ asset('images/about.jpg') }}" data-caption="How We Work">
                        How We Work
                      </a>
                    </dd>
                  </dl>
                </div>
                <div class="Imgtab">
                  <div class="img-frame">
                    <img src="{{ $resolveImage($settings->solutions_bg_image, 'images/solutions.jpg') }}" alt="Interior Solutions">
                  </div>
                  <div class="img-caption">Whole-Home Interior Solutions</div>
                </div>
              </div>
            </div>
          </li>

          <!-- 3. Portfolio (Reversed: Image left, Links right — exact Boloni 3rd item) -->
          <li class="{{ request()->routeIs('portfolio.*') ? 'current' : '' }}">
            <span>
              <a href="{{ route('portfolio.index') }}">Portfolio</a>
              <i class="arr" aria-hidden="true"></i>
            </span>
            <div class="NavPull">
              <div class="inner">
                <div class="Navtab">
                  <dl>
                    <dd>
                      <a href="{{ route('portfolio.index') }}" data-preview="{{ $firstProjImg }}" data-caption="All Featured Projects">
                        All Projects<i></i>
                      </a>
                    </dd>
                    @foreach(($navProjects ?? collect()) as $navProject)
                      @php $navProjImgUrl = $resolveImage($navProject->cover_image, 'images/hero.jpg'); @endphp
                      <dd>
                        <a href="{{ route('portfolio.show', $navProject->slug) }}" data-preview="{{ $navProjImgUrl }}" data-caption="{{ $navProject->title }}">
                          {{ $navProject->title }}
                        </a>
                      </dd>
                    @endforeach
                  </dl>
                </div>
                <div class="Imgtab">
                  <div class="img-frame">
                    <img src="{{ $firstProjImg }}" alt="Portfolio Preview">
                  </div>
                  <div class="img-caption">{{ ($navProjects ?? collect())->first()?->title ?? 'Featured Projects' }}</div>
                </div>
              </div>
            </div>
          </li>

          <!-- 4. About / Adorn World (Reversed: Image left, Links right — exact Boloni 4th item) -->
          <li class="{{ request()->routeIs('about.index', 'process.index', 'team.index') ? 'current' : '' }}">
            <span>
              <a href="{{ route('about.index') }}">About</a>
              <i class="arr" aria-hidden="true"></i>
            </span>
            <div class="NavPull">
              <div class="inner">
                <div class="Navtab">
                  <dl>
                    <dd>
                      <a href="{{ route('about.index') }}" data-preview="{{ $resolveImage($settings->about_image, 'images/about.jpg') }}" data-caption="About {{ $settings->company_name }}">
                        About Company
                      </a>
                    </dd>
                    <dd>
                      <a href="{{ route('process.index') }}" data-preview="{{ asset('images/gallery-2.jpg') }}" data-caption="Five-Step Turnkey Process">
                        How We Work
                      </a>
                    </dd>
                    <dd>
                      <a href="{{ route('team.index') }}" data-preview="{{ asset('images/gallery-1.jpg') }}" data-caption="Leadership & Partners">
                        Team
                      </a>
                    </dd>
                    <dd>
                      <a href="{{ route('showroom.index') }}" data-preview="{{ asset('images/gallery-3.jpg') }}" data-caption="Showroom & Design Hub">
                        Showroom
                      </a>
                    </dd>
                  </dl>
                </div>
                <div class="Imgtab">
                  <div class="img-frame">
                    <img src="{{ $resolveImage($settings->about_image, 'images/about.jpg') }}" alt="About {{ $settings->company_name }}">
                  </div>
                  <div class="img-caption">{{ $settings->company_name ?? 'Adorn Trading PLC' }}</div>
                </div>
              </div>
            </div>
          </li>

          <!-- 5. Contact (no dropdown arrow) -->
          <li class="noarr {{ request()->routeIs('contact.index') ? 'current' : '' }}">
            <span>
              <a href="{{ route('contact.index') }}">Contact</a>
            </span>
          </li>
        </ul>
      </nav>

      <!-- Map Pin (Showroom Location) -->
      <div class="wz">
        <a href="{{ route('showroom.index') }}" title="Showroom & Location" aria-label="Showroom Location">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
        </a>
      </div>

      <!-- Language Selector -->
      <div class="language" aria-label="Language">
        <div class="name">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
          <span>EN</span>
        </div>
        <ul>
          <li><a href="{{ route('home') }}">EN</a></li>
          <li><a href="{{ route('contact.index') }}">ET / Global</a></li>
        </ul>
      </div>

      <!-- Search Drawer -->
      <div class="search">
        <button type="button" class="search-btn" aria-label="Search Products">
          <svg class="icon-search" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <svg class="icon-close" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
        <div class="box">
          <form method="GET" action="{{ route('products.index') }}" class="casket">
            <input id="TopKey" type="text" name="q" class="text" placeholder="Enter Keyword Search" aria-label="Enter Keyword Search">
            <button id="TopBtn" type="submit" class="btn" aria-label="Submit search">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
          </form>
        </div>
      </div>

      <!-- Mobile Menu Toggle -->
      <button type="button" class="rightMenuBtn" aria-label="Toggle Menu">
        <span class="openMenu"></span>
      </button>
    </div>
  </div>
</header>

<main id="main-wrapper">
  @yield('content')
</main>

@if(! View::hasSection('hide_layout_footer'))
  @include('partials.footer')
@endif

<!-- Floating Right Widget (Exact Boloni EMAIL / TOP / Gold Chat buttons) -->
<ul class="floatRight" aria-label="Quick Actions">
  <li>
    <a href="mailto:{{ $settings->contact_email ?? 'info@adorntrading.com' }}" aria-label="Email Us">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="1"></rect><polyline points="3 7 12 13 21 7"></polyline></svg>
      <span>Email</span>
    </a>
    <div class="tip">
      <small>Direct Consultation</small>
      <span>{{ $settings->contact_email ?? 'info@adorntrading.com' }}</span>
    </div>
  </li>
  <li>
    <button type="button" class="Top" aria-label="Back to Top">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"></polyline></svg>
      <span>Top</span>
    </button>
  </li>
  <li>
    <a href="{{ request()->routeIs('home') ? '#contact' : route('contact.index') }}" class="ly" aria-label="Request a Quote" title="Request a Consultation">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
    </a>
  </li>
</ul>

<script src="{{ asset('js/adorn-boloni.js') }}?v=7" defer></script>
@stack('scripts')
</body>
</html>
