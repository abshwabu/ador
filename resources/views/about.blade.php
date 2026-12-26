@extends('layouts.app')

@section('title', 'About Company | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', $settings->about_body ?? 'Learn about Adorn Trading PLC, our global procurement vision, and turnkey interior finishing expertise in Ethiopia.')

@section('content')
<section class="column-banner">
  <img src="{{ $resolveImage($settings->about_image, 'images/about.jpg') }}" alt="About {{ $settings->company_name }}">
  <div class="box">
    <h1 class="title wow fadeInUp" data-wow-delay="0.1s">{{ strtoupper($settings->about_kicker ?? 'ABOUT ADORN TRADING PLC') }}</h1>
    <p class="name wow fadeInUp" data-wow-delay="0.25s">{{ $settings->tagline ?? 'Design. Source. Deliver.' }}</p>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <span class="current-loc">About Company</span>
  </div>
</nav>

<section class="Casa boloni-light-bg">
  <div class="w1600">
    @include('partials.about-submenu')

    <!-- Editorial Brand Profile (Exact Boloni Knowledge layout) -->
    <div class="designer" style="margin-top: 0.25rem;">
      <div class="flex">
        <div class="img wow fadeInLeft">
          <img src="{{ $resolveImage($settings->about_image, 'images/about.jpg') }}" alt="{{ $settings->company_name }}">
        </div>
        <div class="box wow fadeInRight">
          <div class="bg-en">{{ strtoupper($settings->short_name ?? 'ADORN') }}</div>
          <div class="casket">
            <h2 class="public-title2">{{ $settings->about_heading ?? 'A local partner with a global supply vision.' }}</h2>
            <div class="name">{{ $settings->company_name ?? 'Adorn Trading PLC' }} · {{ $settings->contact_address ?? 'Addis Ababa, Ethiopia' }}</div>
            <p class="text">{{ $settings->about_body ?? 'Adorn Trading PLC is positioned as an Ethiopian interior finishing and design firm based in Addis Ababa, serving residential villas, commercial offices and multi-unit apartments.' }}</p>

            <div style="margin-top: 0.3rem; display: grid; gap: 0.16rem;">
              @if(!empty($settings->about_check_1_title))
                <div style="border-left: 2px solid var(--gold-warm); padding-left: 0.16rem;">
                  <strong style="display: block; font-size: 0.16rem; color: #111111;">{{ $settings->about_check_1_title }}</strong>
                  <span style="font-size: 0.145rem; color: #555555;">{{ $settings->about_check_1_text }}</span>
                </div>
              @endif
              @if(!empty($settings->about_check_2_title))
                <div style="border-left: 2px solid var(--gold-warm); padding-left: 0.16rem;">
                  <strong style="display: block; font-size: 0.16rem; color: #111111;">{{ $settings->about_check_2_title }}</strong>
                  <span style="font-size: 0.145rem; color: #555555;">{{ $settings->about_check_2_text }}</span>
                </div>
              @endif
              @if(!empty($settings->about_check_3_title))
                <div style="border-left: 2px solid var(--gold-warm); padding-left: 0.16rem;">
                  <strong style="display: block; font-size: 0.16rem; color: #111111;">{{ $settings->about_check_3_title }}</strong>
                  <span style="font-size: 0.145rem; color: #555555;">{{ $settings->about_check_3_text }}</span>
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 6-Photo Architectural Staggered Mosaic (Boloni Knowledge style) -->
    @if($projects->isNotEmpty() || $galleryItems->isNotEmpty())
      <div style="margin-top: 0.85rem;">
        <div class="product-editorial-head" style="margin-top: 0;">
          <h2 class="public-title2" style="font-size: 0.44rem;">{{ $settings->network_kicker ?? 'GLOBAL SUPPLY NETWORK' }}</h2>
          <p class="sub">{{ $settings->network_intro ?? '' }}</p>
        </div>

        <div class="Case_Sj" style="padding: 0; background: transparent;">
          <ul>
            @foreach($projects->take(6) as $proj)
              <li class="wow zoomIn" data-wow-delay="{{ ($loop->index % 3) * 0.1 }}s">
                <a href="{{ route('portfolio.show', $proj->slug) }}">
                  <div class="img">
                    <img src="{{ $resolveImage($proj->cover_image, 'images/hero.jpg') }}" alt="{{ $proj->title }}" loading="lazy">
                    <div class="eye" aria-hidden="true">
                      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </div>
                  </div>
                </a>
                <h3 class="tit" style="margin-top: 0.1rem;">
                  <a href="{{ route('portfolio.show', $proj->slug) }}">{{ $proj->title }}</a>
                </h3>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
