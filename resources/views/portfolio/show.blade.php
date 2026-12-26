@extends('layouts.app')

@section('title', $project->title . ' | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', $project->excerpt ?? ($project->title . ' — Project by ' . ($settings->company_name ?? 'Adorn Trading PLC')))

@section('content')
<!-- 1. Full-Bleed Architectural Hero Banner (Exact Boloni .shij-banner) -->
<section class="column-banner shij-banner">
  <img src="{{ $resolveImage($project->cover_image, 'images/hero.jpg') }}" alt="{{ $project->title }}">
  <div class="txt">
    <div class="en wow fadeInUp" data-wow-delay="0.1s">Project | {{ $project->location ?? 'Addis Ababa, Ethiopia' }}</div>
    <h1 class="cn wow fadeInUp" data-wow-delay="0.28s">{{ $project->title }}</h1>
    <div class="subtit wow fadeInUp" data-wow-delay="0.45s">{{ $project->category ?? 'Interior Finishing' }} · {{ $project->year ?? '2026' }}</div>
  </div>
</section>

<!-- 2. Warm Taupe Editorial Intro Block (Exact Boloni .Case_SjInfo_part1) -->
<div class="Case_SjInfo">
  <section class="Case_SjInfo_part1">
    <div class="w1600">
      <div class="title wow fadeInUp">{{ $project->title }}</div>
      @if($project->excerpt)
        <div class="subtitle wow fadeInUp" data-wow-delay="0.15s">{{ $project->excerpt }}</div>
      @endif

      <div class="project-specs wow fadeInUp" data-wow-delay="0.25s">
        <div>
          <small>Client</small>
          <b>{{ $project->client ?? 'Private Client' }}</b>
        </div>
        <div>
          <small>Location</small>
          <b>{{ $project->location ?? 'Addis Ababa, Ethiopia' }}</b>
        </div>
        <div>
          <small>Year</small>
          <b>{{ $project->year ?? '2026' }}</b>
        </div>
        <div>
          <small>Category</small>
          <b>{{ $project->category ?? 'Interior Finishing' }}</b>
        </div>
      </div>

      @if($project->body)
        <div class="con wow fadeInUp" data-wow-delay="0.35s">
          {!! nl2br(e($project->body)) !!}
        </div>
      @endif
    </div>

    <div class="img wow zoomIn">
      <img src="{{ $resolveImage($project->cover_image, 'images/hero.jpg') }}" alt="{{ $project->title }}">
    </div>
  </section>

  <!-- 3. Alternating 50/50 Story + Gallery Chapters (Exact Boloni .Case_SjInfo_part2) -->
  @if($project->images && $project->images->isNotEmpty())
    <section class="Case_SjInfo_part2">
      <div class="w1600 project-gallery-grid">
        @foreach($project->images as $index => $image)
          <div class="pagebox wow fadeInUp">
            <div class="pageboxt">
              <div class="txt">
                <div class="tit_num">{{ sprintf('%02d.', $index + 1) }}</div>
                <div class="tit_en">{{ $image->caption ?? ($project->title . ' — Detail View') }}</div>
                <div class="con">
                  Photo {{ sprintf('%02d', $index + 1) }} of {{ sprintf('%02d', count($project->images)) }} · {{ $project->category ?? 'Architectural Finishing' }} executed in {{ $project->location ?? 'Addis Ababa' }}.
                </div>
                <div class="public-more dark-mode" style="margin-top: 0.28rem;">
                  <button type="button" onclick="openProjectLightbox({{ $index }})">Enlarge Photo</button>
                </div>
              </div>
              <div
                class="imgslider project-gallery-item"
                onclick="openProjectLightbox({{ $index }})"
                onkeydown="if(event.key==='Enter'||event.key===' '){openProjectLightbox({{ $index }});event.preventDefault();}"
                role="button"
                tabindex="0"
                aria-label="Enlarge Photo {{ $index + 1 }}: {{ $image->caption ?? $project->title }}"
              >
                <img src="{{ $resolveImage($image->image_path, 'images/gallery-1.jpg') }}" alt="{{ $image->caption ?? ($project->title . ' gallery image ' . ($index + 1)) }}" loading="lazy">
                <span class="zoom-pill">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                  Enlarge Photo
                </span>
              </div>
            </div>
          </div>
        @endforeach

        @if($project->images->count() > 1)
          <!-- Wide Interactive Boloni Carousel -->
          <div class="pageboxb wow fadeInUp" style="margin-top: 0.4rem;">
            <div class="boloni-slider">
              <div class="boloni-slider-track">
                @foreach($project->images as $index => $image)
                  <div class="boloni-slider-slide">
                    <img
                      src="{{ $resolveImage($image->image_path, 'images/gallery-1.jpg') }}"
                      alt="{{ $image->caption ?? $project->title }}"
                      style="width: 100%; height: 6.2rem; object-fit: cover; cursor: pointer;"
                      onclick="openProjectLightbox({{ $index }})"
                    >
                  </div>
                @endforeach
              </div>
              <button type="button" class="prev" aria-label="Previous slide">&lsaquo;</button>
              <button type="button" class="next" aria-label="Next slide">&rsaquo;</button>
              <div class="boloni-slider-dots">
                @foreach($project->images as $index => $image)
                  <button type="button" class="{{ $index === 0 ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
              </div>
            </div>
          </div>
        @endif
      </div>
    </section>

    <!-- Interactive Project Lightbox Modal -->
    <div id="projectLightbox" class="boloni-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="{{ $project->title }} Image Viewer">
      <div class="boloni-modal-backdrop" onclick="closeProjectLightbox()"></div>
      <div class="boloni-modal-dialog">
        <button type="button" class="boloni-modal-close" onclick="closeProjectLightbox()" aria-label="Close image viewer">&times;</button>

        <div class="boloni-modal-media" style="min-height: 5.4rem;">
          @if(count($project->images) > 1)
            <button type="button" class="boloni-modal-nav prev" onclick="prevLightboxSlide()" aria-label="Previous image">&lsaquo;</button>
          @endif

          <img id="lightboxMainImg" src="{{ $resolveImage($project->images->first()->image_path, 'images/gallery-1.jpg') }}" alt="{{ $project->images->first()->caption ?? $project->title }}">

          @if(count($project->images) > 1)
            <button type="button" class="boloni-modal-nav next" onclick="nextLightboxSlide()" aria-label="Next image">&rsaquo;</button>
          @endif
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.18rem 0.3rem; background: #191919; color: #ffffff; gap: 0.2rem; flex-wrap: wrap;">
          <p id="lightboxCaption" style="font-size: 0.16rem; color: #f0f0f0;">{{ $project->images->first()->caption ?? $project->title }}</p>
          <div id="lightboxCounter" style="font-family: var(--font-display); font-size: 0.14rem; letter-spacing: 0.12em; color: var(--gold-champagne);">
            Photo 01 of {{ sprintf('%02d', count($project->images)) }}
          </div>
        </div>

        @if(count($project->images) > 1)
          <div class="boloni-modal-thumbs">
            @foreach($project->images as $idx => $img)
              <button type="button" class="boloni-modal-thumb {{ $idx === 0 ? 'active' : '' }}" onclick="goToLightboxSlide({{ $idx }})" aria-label="View photo {{ $idx + 1 }}">
                <img src="{{ $resolveImage($img->image_path, 'images/gallery-1.jpg') }}" alt="">
              </button>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  @endif

  <!-- 4. Related Projects Showcase -->
  @if(isset($relatedProjects) && $relatedProjects->isNotEmpty())
    <section class="Case_Sj boloni-light-bg">
      <div class="w1600">
        <div class="product-editorial-head" style="margin-top: 0;">
          <h2 class="public-title2" style="font-size: 0.44rem;">RELATED PROJECTS</h2>
          <p class="sub">See how we bring luxury finishing and project procurement to diverse residential and commercial spaces.</p>
        </div>

        <ul>
          @foreach($relatedProjects as $related)
            <li class="wow fadeInUp" data-wow-delay="{{ $loop->index * 0.1 }}s">
              <a href="{{ route('portfolio.show', $related->slug) }}">
                <div class="img">
                  <img src="{{ $resolveImage($related->cover_image, 'images/hero.jpg') }}" alt="{{ $related->title }}" loading="lazy">
                  <div class="eye" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                  </div>
                </div>
              </a>
              <div class="meta-line">
                <span>{{ $related->category ?? 'Project' }}</span>
                <span>{{ $related->location ?? 'Addis Ababa' }}</span>
              </div>
              <h3 class="tit">
                <a href="{{ route('portfolio.show', $related->slug) }}">{{ $related->title }}</a>
              </h3>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif
</div>
@endsection

@if($project->images && $project->images->isNotEmpty())
@push('scripts')
<script>
(function () {
  const projectGalleryData = [
    @foreach($project->images as $img)
      {
        src: "{{ $resolveImage($img->image_path, 'images/gallery-1.jpg') }}",
        caption: "{{ addslashes($img->caption ?? $project->title) }}"
      },
    @endforeach
  ];

  let currentLightboxIndex = 0;
  const lightboxModal = document.getElementById('projectLightbox');
  const lightboxImg = document.getElementById('lightboxMainImg');
  const lightboxCaption = document.getElementById('lightboxCaption');
  const lightboxCounter = document.getElementById('lightboxCounter');
  const lightboxThumbs = document.querySelectorAll('.boloni-modal-thumb');

  function updateLightbox(index) {
    if (!projectGalleryData.length) return;
    currentLightboxIndex = (index + projectGalleryData.length) % projectGalleryData.length;
    const item = projectGalleryData[currentLightboxIndex];
    if (lightboxImg) {
      lightboxImg.src = item.src;
      lightboxImg.alt = item.caption;
    }
    if (lightboxCaption) lightboxCaption.textContent = item.caption;
    if (lightboxCounter) {
      lightboxCounter.textContent = `Photo ${String(currentLightboxIndex + 1).padStart(2, '0')} of ${String(projectGalleryData.length).padStart(2, '0')}`;
    }
    lightboxThumbs.forEach((thumb, i) => {
      thumb.classList.toggle('active', i === currentLightboxIndex);
    });
  }

  window.openProjectLightbox = function (index) {
    updateLightbox(index);
    if (lightboxModal) {
      lightboxModal.classList.add('active');
      lightboxModal.setAttribute('aria-hidden', 'false');
    }
    document.body.style.overflow = 'hidden';
  };

  window.closeProjectLightbox = function () {
    if (lightboxModal) {
      lightboxModal.classList.remove('active');
      lightboxModal.setAttribute('aria-hidden', 'true');
    }
    document.body.style.overflow = '';
  };

  window.nextLightboxSlide = function () {
    updateLightbox(currentLightboxIndex + 1);
  };

  window.prevLightboxSlide = function () {
    updateLightbox(currentLightboxIndex - 1);
  };

  window.goToLightboxSlide = function (index) {
    updateLightbox(index);
  };

  document.addEventListener('keydown', function (e) {
    if (!lightboxModal || !lightboxModal.classList.contains('active')) return;
    if (e.key === 'Escape') closeProjectLightbox();
    if (e.key === 'ArrowRight') nextLightboxSlide();
    if (e.key === 'ArrowLeft') prevLightboxSlide();
  });
})();
</script>
@endpush
@endif
