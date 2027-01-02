@extends('layouts.app')

@section('title', 'How We Work | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', $settings->process_intro ?? 'A clear five-step turnkey workflow from architectural brief and quotation to production QC and on-site installation in Ethiopia.')

@section('content')
@php
  $fallbackImages = [
    asset('images/about.jpg'),
    asset('images/products/kitchen-cabinets.jpg'),
    asset('images/products/material-samples.jpg'),
    asset('images/gallery-2.jpg'),
    asset('images/gallery-1.jpg'),
  ];
@endphp

<section class="column-banner">
  <img src="{{ $resolveImage($settings->process_banner_image, 'images/gallery-2.jpg') }}" alt="How We Work">
  <div class="box">
    <h1 class="title wow fadeInUp" data-wow-delay="0.1s">{{ strtoupper($settings->process_kicker ?? 'HOW WE WORK') }}</h1>
    <p class="name wow fadeInUp" data-wow-delay="0.25s">{{ $settings->process_heading ?? 'A clear five-step workflow.' }}</p>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about.index') }}">About</a>
    <span class="current-loc">How We Work</span>
  </div>
</nav>

<section class="BoloniHistory boloni-light-bg">
  <div class="w1600">
    @include('partials.about-submenu')

    <div class="product-editorial-head wow fadeInUp" style="margin-top: 0.1rem;">
      <h2 class="public-title2" style="font-size: 0.46rem;">{{ $settings->process_heading ?? 'A clear five-step workflow.' }}</h2>
      @if($settings->process_intro)
        <p class="sub">{{ $settings->process_intro }}</p>
      @endif
    </div>

    <!-- Exact Boloni History Center-Spine Alternating Timeline -->
    <ul class="timeline-list">
      @foreach($processSteps as $step)
        @php
          $stepImg = $step->image
            ? $resolveImage($step->image, $fallbackImages[$loop->index % count($fallbackImages)])
            : $fallbackImages[$loop->index % count($fallbackImages)];
        @endphp
        <li class="wow {{ $loop->odd ? 'fadeInLeft' : 'fadeInRight' }}" data-wow-delay="{{ $loop->index * 0.1 }}s">
          <div class="item">
            <div class="img" onclick="openTimelinePreview('{{ $stepImg }}', '{{ addslashes($step->step_label ?? sprintf('STEP %02d', $loop->iteration)) }}', '{{ addslashes($step->title) }}', '{{ addslashes($step->description) }}')" role="button" tabindex="0">
              <img src="{{ $stepImg }}" alt="{{ $step->title }}" loading="lazy">
            </div>
            <div class="box">
              <div class="time">{{ $step->step_label ?? sprintf('STEP %02d', $loop->iteration) }}</div>
              <h3 class="title">{{ $step->title }}</h3>
              <p class="text">{{ $step->description }}</p>
            </div>
          </div>
        </li>
      @endforeach
    </ul>

    <div class="public-more dark-mode" style="margin-top: 0.4rem;">
      <a href="{{ route('contact.index') }}">Start Step 01 Today</a>
    </div>
  </div>
</section>

<!-- Dark Translucent Timeline Lightbox Modal -->
<div id="timelineModal" class="boloni-modal" role="dialog" aria-modal="true" aria-label="Process Step Preview">
  <div class="boloni-modal-backdrop" onclick="closeTimelinePreview()"></div>
  <div class="boloni-modal-dialog">
    <button type="button" class="boloni-modal-close" onclick="closeTimelinePreview()" aria-label="Close">&times;</button>
    <div class="boloni-modal-layout">
      <div class="boloni-modal-media">
        <img id="timelineModalImg" src="" alt="Process Stage">
      </div>
      <div class="boloni-modal-info">
        <div class="boloni-modal-kicker" id="timelineModalStep"></div>
        <h3 class="boloni-modal-title" id="timelineModalTitle"></h3>
        <p class="boloni-modal-desc" id="timelineModalDesc"></p>
        <div class="public-more" style="margin: 0.16rem 0 0;">
          <a href="{{ route('contact.index') }}">Request Consultation</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const modal = document.getElementById('timelineModal');
  window.openTimelinePreview = function (img, step, title, desc) {
    document.getElementById('timelineModalImg').src = img;
    document.getElementById('timelineModalStep').textContent = step;
    document.getElementById('timelineModalTitle').textContent = title;
    document.getElementById('timelineModalDesc').textContent = desc;
    if (modal) modal.classList.add('show');
  };
  window.closeTimelinePreview = function () {
    if (modal) modal.classList.remove('show');
  };
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal && modal.classList.contains('show')) {
      closeTimelinePreview();
    }
  });
})();
</script>
@endpush
