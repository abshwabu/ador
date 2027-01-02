@extends('layouts.app')

@section('title', 'Showroom & Gallery | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', $settings->quote_text ?? 'Experience physical material samples, kitchens, wardrobes, tiles, and architectural systems at our Addis Ababa showroom.')

@section('content')
<section class="column-banner">
  <img src="{{ $resolveImage($settings->showroom_bg_image, 'images/gallery-3.jpg') }}" alt="Showroom & Design Hub">
  <div class="box">
    <h1 class="title wow fadeInUp" data-wow-delay="0.1s">{{ strtoupper($settings->quote_kicker ?? 'SHOWROOM & DESIGN HUB') }}</h1>
    <p class="name wow fadeInUp" data-wow-delay="0.25s">{{ $settings->quote_heading ?? 'Experience the materials before you build.' }}</p>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about.index') }}">About</a>
    <span class="current-loc">Showroom &amp; Gallery</span>
  </div>
</nav>

<section class="Products-details boloni-light-bg">
  <div class="w1600">
    @include('partials.about-submenu')

    @if($galleryItems->isNotEmpty())
      <!-- Lifestyle / Showroom Pill Selector (Exact Boloni .category) -->
      <div class="category" style="margin-bottom: 0.55rem;">
        <ul>
          @foreach($galleryItems as $gItem)
            <li class="{{ $loop->first ? 'on' : '' }}">
              <a href="#gallery-{{ $gItem->id }}">
                <span>{{ $gItem->title }}</span>
                <span aria-hidden="true">&rsaquo;</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="product-editorial-head wow fadeInUp" style="margin-top: 0.25rem;">
      <h2 class="public-title2" style="font-size: 0.46rem;">{{ $settings->quote_heading ?? 'Experience the materials before you build.' }}</h2>
      <p class="sub">{{ $settings->quote_text ?? 'Our Addis Ababa showroom concept brings kitchens, wardrobes, tiles, sanitary ware, aluminium systems, lighting, furniture and material samples together with consultation and design support.' }}</p>
    </div>

    <!-- Full-Bleed Architectural Lifestyle Bands -->
    <div class="Case_SjInfo" style="background: transparent;">
      <div class="Case_SjInfo_part2">
        @foreach($galleryItems as $index => $item)
          <div id="gallery-{{ $item->id }}" class="pagebox wow fadeInUp">
            <div class="pageboxt" style="background: #ffffff; border: 1px solid #e7e5e0;">
              <div class="txt">
                <div class="tit_num">{{ sprintf('%02d.', $index + 1) }}</div>
                <div class="tit_en">{{ $item->title }}</div>
                @if($item->caption)
                  <div style="font-size: 0.13rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold-warm); margin-bottom: 0.12rem;">{{ $item->caption }}</div>
                @endif
                <div class="con">{{ $item->explanation ?: $item->description }}</div>
              </div>
              <div class="imgslider">
                <img src="{{ $resolveImage($item->image, 'images/gallery-1.jpg') }}" alt="{{ $item->title }}" loading="lazy">
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="public-more dark-mode">
      <a href="{{ $settings->quote_button_link ?: route('contact.index') }}">{{ $settings->quote_button_text ?? 'Plan a Showroom Visit' }}</a>
    </div>
  </div>
</section>
@endsection
