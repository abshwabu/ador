@extends('layouts.app')

@section('title', 'Portfolio & Projects | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', 'Explore our portfolio of luxury residential villas, developer mock-up apartments, and commercial projects in Addis Ababa, Ethiopia.')

@section('content')
@php
  $categories = $projects->pluck('category')->filter()->unique()->values();
@endphp

<section class="column-banner shij-banner">
  <img src="{{ $resolveImage($settings->portfolio_bg_image ?: ($projects->first()?->cover_image ?? 'images/hero.jpg'), 'images/hero.jpg') }}" alt="Portfolio & Projects">
  <div class="txt">
    <h1 class="en wow fadeInUp" data-wow-delay="0.1s">{{ strtoupper($settings->portfolio_heading ?? 'CRAFTED SPACES. PROVEN DELIVERY.') }}</h1>
    <div class="cn wow fadeInUp" data-wow-delay="0.25s">{{ $settings->portfolio_subtitle ?? 'Featured Work & Case Studies' }}</div>
    <div class="subtit wow fadeInUp" data-wow-delay="0.4s">{{ $settings->contact_address ?? 'Addis Ababa, Ethiopia' }}</div>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <span class="current-loc">Portfolio</span>
  </div>
</nav>

<section class="Case_Sj">
  <div class="w1600">
    @if($categories->count() > 1)
      <div class="filter-tabs" role="tablist" aria-label="Filter projects by category">
        <button type="button" class="filter-tab active" data-filter="all">All Projects</button>
        @foreach($categories as $category)
          <button type="button" class="filter-tab" data-filter="{{ strtolower($category) }}">{{ $category }}</button>
        @endforeach
      </div>
    @endif

    <ul id="portfolioGrid">
      @forelse($projects as $project)
        <li class="wow fadeInUp" data-category="{{ strtolower((string) $project->category) }}" data-wow-delay="{{ ($loop->index % 3) * 0.1 }}s">
          <a href="{{ route('portfolio.show', $project->slug) }}">
            <div class="img">
              <img src="{{ $resolveImage($project->cover_image, 'images/hero.jpg') }}" alt="{{ $project->title }}" loading="lazy">
              <div class="eye" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </div>
            </div>
          </a>
          <div class="meta-line">
            <span>{{ $project->category ?? 'Interior Finishing' }}</span>
            <span>{{ $project->location ?? 'Addis Ababa' }} · {{ $project->year ?? '2026' }}</span>
          </div>
          <h2 class="tit">
            <a href="{{ route('portfolio.show', $project->slug) }}">{{ $project->title }}</a>
          </h2>
          @if($project->excerpt)
            <p class="excerpt">{{ $project->excerpt }}</p>
          @endif
        </li>
      @empty
        <li style="grid-column: 1 / -1; text-align: center; padding: 0.8rem 0; color: #666666;">
          No portfolio projects published yet.
        </li>
      @endforelse
    </ul>

    <div class="section8" style="margin-top: 0.9rem; background-image: url('{{ $resolveImage($settings->hero_image, 'images/hero.jpg') }}');">
      <div class="w1600 flex" style="width: 90%; min-height: 2.9rem;">
        <div>
          <div class="title" style="font-size: 0.38rem; max-width: 100%;">Have an Interior Project in Mind?</div>
          <div class="sub">From architectural brief and factory procurement to container delivery and precision assembly in Ethiopia.</div>
        </div>
        <div class="public-more">
          <a href="{{ route('contact.index') }}">Discuss Your Project</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
  const tabs = document.querySelectorAll('.Case_Sj .filter-tab');
  const cards = document.querySelectorAll('#portfolioGrid > li[data-category]');
  if (!tabs.length || !cards.length) return;

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const target = tab.getAttribute('data-filter');
      tabs.forEach((t) => t.classList.toggle('active', t === tab));
      cards.forEach((card) => {
        const cat = card.getAttribute('data-category');
        card.style.display = target === 'all' || cat === target ? '' : 'none';
      });
    });
  });
})();
</script>
@endpush
