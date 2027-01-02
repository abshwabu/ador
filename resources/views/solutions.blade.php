@extends('layouts.app')

@section('title', 'Whole-Home Solutions | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', $settings->solutions_partner_text ?? 'Turnkey interior finishing, procurement, and project management solutions in Addis Ababa, Ethiopia.')

@section('content')
<section class="column-banner">
  <img src="{{ $resolveImage($settings->solutions_bg_image, 'images/solutions.jpg') }}" alt="Whole-Home Solutions">
  <div class="box">
    <h1 class="title wow fadeInUp" data-wow-delay="0.1s">WHOLE-HOME SOLUTIONS</h1>
    <p class="name wow fadeInUp" data-wow-delay="0.25s">{{ $settings->solutions_partner_title ?? 'One coordinated project journey.' }}</p>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <span class="current-loc">Solutions</span>
  </div>
</nav>

<section class="Dealer-section boloni-light-bg">
  <div class="w1600">
    @include('partials.about-submenu')

    <div class="product-editorial-head wow fadeInUp" style="margin-top: 0.2rem;">
      <h2 class="public-title2">{{ $settings->solutions_partner_title ?? 'One coordinated project journey.' }}</h2>
      <p class="sub">{{ $settings->solutions_partner_text ?? 'We support luxury private villas, real-estate developer mock-up apartments, boutique hotels and commercial offices with dedicated architectural consultation, material selection, and end-to-end execution.' }}</p>
    </div>

    <!-- Alternating 01–04 Service Rows (Exact Boloni /Dealer/index.html rhythm) -->
    <div>
      @foreach($services as $service)
        <div id="service-{{ $service->id }}" class="dealer-row wow fadeInUp" data-wow-delay="{{ $loop->index * 0.08 }}s">
          <div class="dealer-row-num">{{ sprintf('%02d.', $loop->iteration) }}</div>
          <div class="dealer-row-body">
            <h3>{{ $service->title }}</h3>
            <p>{{ $service->description }}</p>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Global Supply Network 4 Pillars -->
    <div style="margin-top: 0.9rem; background: var(--bg-dark); color: #ffffff; padding: 0.7rem 0.55rem;">
      <div style="text-align: center; margin-bottom: 0.45rem;">
        <div style="font-size: 0.14rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--gold-champagne); margin-bottom: 0.1rem;">
          {{ $settings->network_kicker ?? 'Global Supply Network' }}
        </div>
        <h2 class="public-title" style="font-size: 0.48rem;">{{ $settings->network_heading ?? 'Built around a local-to-global delivery model.' }}</h2>
        <p class="public-text" style="font-size: 0.18rem;">{{ $settings->network_intro ?? '' }}</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(2.4rem, 1fr)); gap: 0.22rem;">
        <div class="wow fadeInUp" data-wow-delay="0.08s" style="padding: 0.28rem; border: 1px solid rgba(255,255,255,0.14); border-top: 2px solid var(--gold-warm);">
          <div style="font-family: var(--font-display); font-size: 0.32rem; color: var(--gold-champagne);">{{ $settings->network_card_1_title ?? 'Ethiopia' }}</div>
          <p style="margin-top: 0.1rem; font-size: 0.145rem; color: rgba(255,255,255,0.7);">{{ $settings->network_card_1_text ?? 'Client engagement, site work, customs and installation' }}</p>
        </div>
        <div class="wow fadeInUp" data-wow-delay="0.18s" style="padding: 0.28rem; border: 1px solid rgba(255,255,255,0.14); border-top: 2px solid var(--gold-warm);">
          <div style="font-family: var(--font-display); font-size: 0.32rem; color: var(--gold-champagne);">{{ $settings->network_card_2_title ?? 'Global' }}</div>
          <p style="margin-top: 0.1rem; font-size: 0.145rem; color: rgba(255,255,255,0.7);">{{ $settings->network_card_2_text ?? 'Manufacturing, design support and supply coordination' }}</p>
        </div>
        <div class="wow fadeInUp" data-wow-delay="0.28s" style="padding: 0.28rem; border: 1px solid rgba(255,255,255,0.14); border-top: 2px solid var(--gold-warm);">
          <div style="font-family: var(--font-display); font-size: 0.32rem; color: var(--gold-champagne);">{{ $settings->network_card_3_title ?? 'B2B' }}</div>
          <p style="margin-top: 0.1rem; font-size: 0.145rem; color: rgba(255,255,255,0.7);">{{ $settings->network_card_3_text ?? 'Wholesale sourcing and project-based procurement' }}</p>
        </div>
        <div class="wow fadeInUp" data-wow-delay="0.38s" style="padding: 0.28rem; border: 1px solid rgba(255,255,255,0.14); border-top: 2px solid var(--gold-warm);">
          <div style="font-family: var(--font-display); font-size: 0.32rem; color: var(--gold-champagne);">{{ $settings->network_card_4_title ?? 'Turnkey' }}</div>
          <p style="margin-top: 0.1rem; font-size: 0.145rem; color: rgba(255,255,255,0.7);">{{ $settings->network_card_4_text ?? 'Full-scope delivery from sourcing to installation' }}</p>
        </div>
      </div>

      <div class="public-more" style="margin-top: 0.45rem;">
        <a href="{{ $settings->solutions_partner_btn_link ?: route('contact.index') }}">{{ $settings->solutions_partner_btn_text ?? 'Discuss Your Project' }}</a>
      </div>
    </div>
  </div>
</section>
@endsection
