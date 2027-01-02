@extends('layouts.app')

@section('title', $settings->meta_title ?? 'Adorn Trading PLC | Design. Source. Deliver.')
@section('meta_description', $settings->meta_description ?? 'Adorn Trading PLC — Global wholesale furnishing, interior finishing, procurement and project support in Addis Ababa, Ethiopia.')
@section('body_class', 'is-homepage')
@section('hide_layout_footer', '1')

@section('content')
@php
  $heroSlides = collect([
    $resolveImage($settings->hero_image, 'images/hero.jpg'),
    $settings->hero_image_2
      ? $resolveImage($settings->hero_image_2)
      : $resolveImage($galleryItems->get(0)?->image ?? 'images/gallery-1.jpg', 'images/gallery-1.jpg'),
    $settings->hero_image_3
      ? $resolveImage($settings->hero_image_3)
      : $resolveImage($galleryItems->get(1)?->image ?? 'images/gallery-2.jpg', 'images/gallery-2.jpg'),
  ])->filter()->unique()->values();

  $itemsToDisplay = $galleryItems->isNotEmpty() ? $galleryItems : collect([
    (object)[
      'id' => 1,
      'title' => 'Signature Interiors',
      'caption' => '01 · SIGNATURE INTERIORS',
      'description' => 'Warm wood, marble and architectural lighting in open luxury living spaces.',
      'explanation' => 'Bespoke interior finishing designed for high-end residential villas and luxury apartments.',
      'image' => 'images/gallery-1.jpg',
    ],
    (object)[
      'id' => 2,
      'title' => 'Kitchen Solutions',
      'caption' => '02 · KITCHEN SOLUTIONS',
      'description' => 'Premium custom cabinetry, integrated islands, and coordinated kitchen surfaces.',
      'explanation' => 'Turnkey kitchen systems crafted with scratch-resistant quartz countertops and custom pantry joinery.',
      'image' => 'images/gallery-2.jpg',
    ],
    (object)[
      'id' => 3,
      'title' => 'Showroom Experience',
      'caption' => '03 · SHOWROOM EXPERIENCE',
      'description' => 'Material sample displays, architectural profiles, and personalized design consultation.',
      'explanation' => 'Our Addis Ababa design hub brings physical material samples together for hands-on consultation before procurement.',
      'image' => 'images/gallery-3.jpg',
    ],
  ]);

  $galleryJson = $itemsToDisplay->values()->map(function ($item, $idx) use ($resolveImage) {
    return [
      'index' => $idx,
      'title' => $item->title ?? '',
      'caption' => $item->caption ?? '',
      'description' => $item->description ?? '',
      'explanation' => ! empty($item->explanation) ? $item->explanation : ($item->description ?? ''),
      'image' => $resolveImage($item->image ?? 'images/gallery-' . ($idx + 1) . '.jpg', 'images/gallery-' . ($idx + 1) . '.jpg'),
    ];
  });

  // Build 6 tiles for Section 6 (Featured Projects 3x2 grid)
  $featuredTiles = collect();
  foreach ($projects->take(6) as $proj) {
    $featuredTiles->push([
      'title' => $proj->title,
      'category' => $proj->category ?? 'Featured Project',
      'location' => trim(($proj->location ?? 'Addis Ababa') . ($proj->year ? ' · ' . $proj->year : '')),
      'image' => $resolveImage($proj->cover_image, 'images/hero.jpg'),
      'url' => route('portfolio.show', $proj->slug),
    ]);
  }
  if ($featuredTiles->count() < 6) {
    foreach ($itemsToDisplay as $gItem) {
      if ($featuredTiles->count() >= 6) break;
      $featuredTiles->push([
        'title' => $gItem->title,
        'category' => $gItem->caption ?? 'Showroom Showcase',
        'location' => $settings->contact_address ?? 'Addis Ababa, Ethiopia',
        'image' => $resolveImage($gItem->image, 'images/gallery-1.jpg'),
        'url' => route('showroom.index'),
      ]);
    }
  }
  if ($featuredTiles->count() < 6) {
    foreach ($products as $pItem) {
      if ($featuredTiles->count() >= 6) break;
      $featuredTiles->push([
        'title' => $pItem->title,
        'category' => 'Product Collection',
        'location' => $pItem->number_label ?? '',
        'image' => $resolveImage($pItem->image, 'images/products/kitchen-cabinets.jpg'),
        'url' => route('products.show', $pItem),
      ]);
    }
  }

  $fpNavLabels = [
    'Home',
    'Products',
    'Solutions',
    'Inspiration & Team',
    'Global Network',
    'Featured Projects',
    'How We Work',
    'Showroom & Contact',
  ];
@endphp

<!-- Left-edge FullPage vertical dot navigation (Exact Boloni #fp-nav) -->
<div id="fp-nav" class="right" aria-label="Section Navigation">
  <ul>
    @foreach($fpNavLabels as $idx => $label)
      <li>
        <a href="#section-{{ $idx + 1 }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-label="Jump to {{ $label }}">
          <span></span>
        </a>
        <div class="fp-tooltip">{{ $label }}</div>
      </li>
    @endforeach
  </ul>
</div>

<div id="fullpage">
  <div class="fp-track">

    <!-- ====================================================================
         SECTION 1: Full-Viewport Cinematic Hero Slider (.section1)
         ==================================================================== -->
    <section id="home" class="section fp-section section1">
      <div class="ibox">
        <div class="HomeBan">
          @foreach($heroSlides as $sIdx => $slideImg)
            <div class="item {{ $sIdx === 0 ? 'slick-current' : '' }}">
              <div class="imgbox" style="background-image: url('{{ $slideImg }}');"></div>
            </div>
          @endforeach

          <div class="hero-overlay">
            <img
              class="hero-secondary-logo ani0"
              src="{{ $resolveImage($settings->secondary_logo ?? 'images/secondary-logo.png', 'images/secondary-logo.png') }}"
              alt="{{ $settings->company_name ?? 'Adorn Trading PLC' }}"
            >
            <div class="hero-kicker-row ani0">
              <span>{{ $settings->hero_kicker ?? 'Global Wholesale Furnishing' }}</span>
            </div>
            <h1 class="hero-title ani1">
              {{ $settings->hero_heading_line1 ?? 'Design.' }}
              {{ $settings->hero_heading_line2 ?? 'Source.' }}
              {{ $settings->hero_heading_line3 ?? 'Deliver.' }}
            </h1>
            <p class="hero-subtitle ani2">
              {{ $settings->hero_paragraph ?? 'Adorn Trading PLC brings premium interior finishing, furnishing and building-material solutions to Ethiopia through local project expertise and trusted global sourcing partnerships.' }}
            </p>

            <div class="public-more-row ani3">
              <div class="public-more">
                <a href="{{ $settings->hero_primary_button_link ?: route('products.index') }}">{{ $settings->hero_primary_button_text ?? 'Explore Products' }}</a>
              </div>
              <div class="public-more">
                <a href="{{ $settings->hero_secondary_button_link ?: '#contact' }}">{{ $settings->hero_secondary_button_text ?? 'Request a Quote' }}</a>
              </div>
            </div>

            <div class="hero-pillars ani3">
              @if(!empty($settings->hero_card_1))<span class="hero-pillar">{{ $settings->hero_card_1 }}</span>@endif
              @if(!empty($settings->hero_card_2))<span class="hero-pillar">{{ $settings->hero_card_2 }}</span>@endif
              @if(!empty($settings->hero_card_3))<span class="hero-pillar">{{ $settings->hero_card_3 }}</span>@endif
              @if(!empty($settings->hero_card_4))<span class="hero-pillar">{{ $settings->hero_card_4 }}</span>@endif
            </div>
          </div>

          @if($heroSlides->count() > 1)
            <div class="hero-dots" aria-label="Hero slide controls">
              @foreach($heroSlides as $sIdx => $slideImg)
                <button type="button" class="hero-dot {{ $sIdx === 0 ? 'active' : '' }}" aria-label="Hero slide {{ $sIdx + 1 }}"></button>
              @endforeach
            </div>
          @endif

          <button type="button" class="downarr" aria-label="Scroll to next section">
            <span class="sp1"></span>
            <span class="sp2"></span>
          </button>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         SECTION 2: Brand Vision & Dynamic Product Portfolio (.section2)
         ==================================================================== -->
    <section id="products" class="section fp-section section2 flexcenter">
      <div class="ibox" style="background-image: url('{{ $resolveImage($settings->about_image, 'images/about.jpg') }}');">
        <h2 class="public-title ani1">{{ $settings->about_heading ?? 'A local partner with a global supply vision.' }}</h2>
        <p class="public-text ani2">{{ $settings->about_body ?? 'Adorn Trading PLC is positioned as an Ethiopian interior finishing and design firm based in Addis Ababa, serving residential villas, commercial offices and multi-unit apartments.' }}</p>

        <div class="section2-products-strip">
          @foreach($products as $product)
            <a href="{{ route('products.show', $product) }}" class="section2-prod-card">
              <div class="section2-prod-img">
                <img
                  src="{{ $resolveImage($product->image, 'images/products/kitchen-cabinets.jpg') }}"
                  alt="{{ $product->title }}"
                  loading="lazy"
                >
                <span class="section2-prod-num">{{ $product->number_label ?? sprintf('%02d', $loop->iteration) }}</span>
              </div>
              <div class="section2-prod-body">
                <h3>{{ $product->title }}</h3>
                <p>{{ $product->description }}</p>
              </div>
            </a>
          @endforeach
        </div>

        <div class="public-more ani3">
          <a href="{{ route('products.index') }}">Explore the collection</a>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         SECTION 3: Whole-Home Interior Solutions (.section3)
         ==================================================================== -->
    <section id="solutions" class="section fp-section section3 flexcenter">
      <div class="ibox" style="background-image: url('{{ $resolveImage($settings->solutions_bg_image, 'images/solutions.jpg') }}');">
        <h2 class="public-title ani1">{{ $settings->solutions_partner_title ?? 'One coordinated project journey.' }}</h2>
        <p class="public-text ani2">{{ $settings->solutions_partner_text ?? 'We support luxury private villas, real-estate developer mock-up apartments, boutique hotels and commercial offices with dedicated architectural consultation, material selection, and end-to-end execution.' }}</p>

        @if($services->isNotEmpty())
          <div class="section3-services">
            @foreach($services as $service)
              <div class="section3-service-item">
                <span class="section3-service-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->description }}</p>
              </div>
            @endforeach
          </div>
        @endif

        <div class="public-more ani3">
          <a href="{{ route('solutions.index') }}">Explore solutions</a>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         SECTION 4: Visual Inspiration Gallery & Leadership (.section4)
         ==================================================================== -->
    <section id="gallery" class="section fp-section section4 flexcenter">
      <div class="ibox" style="background-image: url('{{ $resolveImage($settings->team_bg_image ?: ($itemsToDisplay->first()?->image ?? 'images/gallery-1.jpg'), 'images/gallery-1.jpg') }}');">
        <h2 class="public-title ani1">{{ $settings->team_heading ?? 'Local leadership with global execution.' }}</h2>
        <p class="public-text ani2">{{ $settings->team_intro ?? 'Combining on-the-ground Ethiopian project execution with direct international manufacturing partnerships.' }}</p>

        <div class="section4-split">
          <!-- Gallery Showcase Cards (clickable to open Boloni dark lightbox) -->
          <div class="section4-gallery-cards">
            @foreach($itemsToDisplay as $gIdx => $item)
              @php $imgUrl = $resolveImage($item->image ?? 'images/gallery-' . ($gIdx + 1) . '.jpg', 'images/gallery-' . ($gIdx + 1) . '.jpg'); @endphp
              <div
                class="section4-gallery-card"
                onclick="openGalleryModal({{ $gIdx }})"
                role="button"
                tabindex="0"
                onkeydown="if(event.key==='Enter'||event.key===' '){openGalleryModal({{ $gIdx }});event.preventDefault();}"
                aria-label="Inspect {{ $item->title }}"
              >
                <img src="{{ $imgUrl }}" alt="{{ $item->title }}" loading="lazy">
                <div class="section4-gallery-meta">
                  @if(!empty($item->caption))<small>{{ $item->caption }}</small>@endif
                  <strong>{{ $item->title }}</strong>
                </div>
              </div>
            @endforeach
          </div>

          <!-- Featured Leadership Roster -->
          <div class="section4-team-panel" id="team">
            <div>
              <div class="section4-team-eyebrow">{{ $settings->team_kicker ?? 'Leadership & Partners' }}</div>
              <div class="section4-team-list">
                @foreach($teamMembers as $member)
                  @php
                    $initials = collect(explode(' ', $member->name))
                      ->filter()
                      ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                      ->take(2)
                      ->implode('');
                  @endphp
                  <div class="section4-team-row">
                    <div class="section4-avatar">
                      @if($member->photo)
                        <img src="{{ $resolveImage($member->photo) }}" alt="{{ $member->name }}">
                      @else
                        {{ $initials ?: 'A' }}
                      @endif
                    </div>
                    <div>
                      <strong>{{ $member->name }}</strong>
                      <span>{{ $member->role }}</span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
            <a href="{{ route('team.index') }}" class="section4-team-link">
              <span>Meet Our Full Team</span>
              <span aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>

        <div class="public-more ani3">
          <a href="{{ route('showroom.index') }}">Explore the gallery</a>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         SECTION 5: Global Supply Network & Animated Counters (.section5)
         ==================================================================== -->
    <section id="about" class="section fp-section section5 flexcenter">
      <div class="ibox" style="background-image: url('{{ $resolveImage($settings->network_bg_image, 'images/products/tiles-surfaces.jpg') }}');">
        <div class="name ani0">{{ $settings->network_kicker ?? 'Global Supply Network' }}</div>
        <h2 class="public-title ani1">{{ $settings->network_heading ?? 'Built around a local-to-global delivery model.' }}</h2>
        <p class="public-text ani2">{{ $settings->network_intro ?? ($settings->company_name . ' connects Ethiopian builders and developers with direct global manufacturing, securing factory-direct B2B pricing, dedicated account management, material sample kits, and end-to-end supply coordination.') }}</p>

        <ul class="list">
          <li>
            <div class="vlue">{{ $settings->network_card_1_title ?? 'Ethiopia' }}</div>
            <div class="title">{{ $settings->network_card_1_text ?? 'Client engagement, site work, customs and installation' }}</div>
          </li>
          <li>
            <div class="vlue">{{ $settings->network_card_2_title ?? 'Global' }}</div>
            <div class="title">{{ $settings->network_card_2_text ?? 'Manufacturing, design support and supply coordination' }}</div>
          </li>
          <li>
            <div class="vlue">{{ $settings->network_card_3_title ?? 'B2B' }}</div>
            <div class="title">{{ $settings->network_card_3_text ?? 'Wholesale sourcing and project-based procurement' }}</div>
          </li>
          <li>
            <div class="vlue">
              <span class="counter" data-num="{{ max($products->count(), 8) }}" data-suffix="+">{{ max($products->count(), 8) }}+</span>
            </div>
            <div class="title">{{ $settings->network_card_4_title ?? 'Turnkey' }} · {{ $settings->network_card_4_text ?? 'Full-scope delivery from sourcing to installation' }}</div>
          </li>
        </ul>

        <div class="public-more ani3">
          <a href="{{ route('about.index') }}">Explore the company</a>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         SECTION 6: Featured Projects 3x2 Full-Bleed Mosaic (.section6)
         ==================================================================== -->
    <section id="portfolio" class="section fp-section section6 flexcenter">
      <div class="ibox" style="background-image: url('{{ $resolveImage($settings->portfolio_bg_image, 'images/gallery-2.jpg') }}');">
        <div class="toptit">
          <h2 class="public-title ani1">{{ $settings->portfolio_heading ?? 'FEATURED PROJECTS' }}</h2>
          <p class="public-text ani2">{{ $settings->portfolio_subtitle ?? 'Start Your Complete Home Solution Journey' }}</p>
        </div>

        <ul class="list">
          @foreach($featuredTiles->take(6) as $tile)
            <li>
              <a href="{{ $tile['url'] }}">
                <div class="imgbox">
                  <img src="{{ $tile['image'] }}" alt="{{ $tile['title'] }}" loading="lazy">
                </div>
                <div class="info">
                  <small>{{ $tile['category'] }}</small>
                  <strong>{{ $tile['title'] }}</strong>
                  @if(!empty($tile['location']))<span>{{ $tile['location'] }}</span>@endif
                </div>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </section>

    <!-- ====================================================================
         SECTION 7: How We Work — Matte Dark Pillars (.section7)
         ==================================================================== -->
    <section id="process" class="section fp-section section7 flexcenter">
      <div class="ibox">
        <div class="w1600">
          <h2 class="public-title ani1">{{ $settings->process_kicker ?? 'How We Work' }}</h2>
          <p class="public-text ani2">{{ $settings->process_heading ?? 'A clear five-step workflow.' }} {{ $settings->process_intro ?? '' }}</p>

          <ul class="list">
            @foreach($processSteps as $step)
              <li>
                <div class="icon" aria-hidden="true">
                  @if($loop->iteration === 1)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="13" y2="17"></line></svg>
                  @elseif($loop->iteration === 2)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                  @elseif($loop->iteration === 3)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                  @elseif($loop->iteration === 4)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><rect x="2" y="7" width="20" height="14" rx="1"></rect><path d="M16 7V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v3"></path></svg>
                  @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                  @endif
                </div>
                <span class="step-label">{{ $step->step_label ?? sprintf('STEP %02d', $loop->iteration) }}</span>
                <h3 class="title">{{ $step->title }}</h3>
                <div class="text">
                  <p>{{ $step->description }}</p>
                </div>
              </li>
            @endforeach
          </ul>

          <div class="public-more ani3">
            <a href="{{ route('process.index') }}">View Full Process</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ====================================================================
         SECTION 8: Pre-Footer Showroom Banner + Consultation Form + Footer
         ==================================================================== -->
    <section id="showroom" class="section fp-section fp-auto-height">
      <div class="section8" style="background-image: url('{{ $resolveImage($settings->showroom_bg_image ?: $settings->hero_image, 'images/hero.jpg') }}');">
        <div class="w1600 flex">
          <div class="ani-left">
            <div style="font-size: 0.14rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--gold-champagne); margin-bottom: 0.12rem;">
              {{ $settings->quote_kicker ?? 'Showroom & Design Hub' }}
            </div>
            <div class="title">{{ $settings->quote_heading ?? 'Experience the materials before you build.' }}</div>
            <div class="sub">{{ $settings->quote_text ?? 'Our Addis Ababa showroom concept brings kitchens, wardrobes, tiles, sanitary ware, aluminium systems, lighting, furniture and material samples together with consultation and design support.' }}</div>
          </div>
          <div class="public-more ani-right">
            <a href="{{ $settings->quote_button_link ?: route('contact.index') }}">{{ $settings->quote_button_text ?? 'Plan a Showroom Visit' }}</a>
          </div>
        </div>
      </div>

      @include('partials.quote-form')

      @include('partials.footer')
    </section>

  </div>
</div>

<!-- Gallery Lightbox Modal (Exact Boloni dark translucent aesthetic) -->
<div id="galleryModal" class="boloni-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" tabindex="-1">
  <div class="boloni-modal-backdrop" onclick="closeGalleryModal()"></div>
  <div class="boloni-modal-dialog">
    <button type="button" class="boloni-modal-close" onclick="closeGalleryModal()" aria-label="Close dialog">&times;</button>
    <div class="boloni-modal-layout">
      <div class="boloni-modal-media">
        <button type="button" class="boloni-modal-nav prev" onclick="prevModalSlide()" aria-label="Previous">&lsaquo;</button>
        <img id="modalImg" src="" alt="Gallery Showcase">
        <button type="button" class="boloni-modal-nav next" onclick="nextModalSlide()" aria-label="Next">&rsaquo;</button>
      </div>
      <div class="boloni-modal-info">
        <div class="boloni-modal-kicker" id="modalKicker"></div>
        <h3 class="boloni-modal-title" id="modalTitle"></h3>
        <p class="boloni-modal-desc" id="modalDesc"></p>
        <p class="boloni-modal-desc" id="modalExplanation" style="color: rgba(255,255,255,0.88); border-top: 1px solid rgba(255,255,255,0.12); padding-top: 0.18rem;"></p>
        <div class="public-more" style="margin: 0.16rem 0 0;">
          <a href="{{ route('contact.index') }}" onclick="closeGalleryModal()">Request Consultation</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const galleryItems = {!! json_encode($galleryJson) !!};
  let currentIdx = 0;

  const modal = document.getElementById('galleryModal');
  const modalImg = document.getElementById('modalImg');
  const modalKicker = document.getElementById('modalKicker');
  const modalTitle = document.getElementById('modalTitle');
  const modalDesc = document.getElementById('modalDesc');
  const modalExplanation = document.getElementById('modalExplanation');

  function syncModal(idx) {
    if (!galleryItems.length) return;
    currentIdx = (idx + galleryItems.length) % galleryItems.length;
    const item = galleryItems[currentIdx];
    if (modalImg) {
      modalImg.src = item.image;
      modalImg.alt = item.title;
    }
    if (modalKicker) modalKicker.textContent = item.caption || '';
    if (modalTitle) modalTitle.textContent = item.title || '';
    if (modalDesc) modalDesc.textContent = item.description || '';
    if (modalExplanation) modalExplanation.textContent = item.explanation || '';
  }

  window.openGalleryModal = function (idx) {
    syncModal(typeof idx === 'number' ? idx : 0);
    if (modal) modal.classList.add('show');
  };

  window.closeGalleryModal = function () {
    if (modal) modal.classList.remove('show');
  };

  window.nextModalSlide = function () {
    syncModal(currentIdx + 1);
  };

  window.prevModalSlide = function () {
    syncModal(currentIdx - 1);
  };

  document.addEventListener('keydown', function (e) {
    if (!modal || !modal.classList.contains('show')) return;
    if (e.key === 'Escape') closeGalleryModal();
    if (e.key === 'ArrowRight') nextModalSlide();
    if (e.key === 'ArrowLeft') prevModalSlide();
  });
})();
</script>
@endpush
