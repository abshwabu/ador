@extends('layouts.app')

@section('title', 'Our Team | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', 'Meet the leadership and team behind ' . ($settings->company_name ?? 'Adorn Trading PLC') . '. Design. Source. Deliver.')

@section('content')
<section class="column-banner">
  <img src="{{ $resolveImage($settings->team_bg_image, 'images/gallery-1.jpg') }}" alt="Leadership & Team">
  <div class="box">
    <h1 class="title wow fadeInUp" data-wow-delay="0.1s">{{ strtoupper($settings->team_kicker ?? 'LEADERSHIP & PARTNERS') }}</h1>
    <p class="name wow fadeInUp" data-wow-delay="0.25s">{{ $settings->team_heading ?? 'Local leadership with global execution.' }}</p>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about.index') }}">About</a>
    <span class="current-loc">Team</span>
  </div>
</nav>

<section class="Casa boloni-light-bg">
  <div class="w1600">
    @include('partials.about-submenu')

    <div class="product-editorial-head wow fadeInUp" style="margin-top: 0.15rem;">
      <h2 class="public-title2" style="font-size: 0.46rem;">{{ $settings->team_heading ?? 'Local leadership with global execution.' }}</h2>
      <p class="sub">{{ $settings->team_intro ?? 'Local Ethiopian project execution combined with direct international manufacturing partnerships.' }}</p>
    </div>

    <!-- Exact Boloni CASA Designer 2-Column Editorial Profiles -->
    @forelse($teamMembers as $member)
      @php
        $parts = collect(explode(' ', trim($member->name)))->filter();
        $firstName = strtoupper($parts->first() ?? 'ADORN');
        $initials = $parts->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
      @endphp
      <article class="designer">
        <div class="flex">
          <div class="img wow {{ $loop->odd ? 'fadeInLeft' : 'fadeInRight' }}" data-wow-delay="0.1s">
            @if($member->photo)
              <img src="{{ $resolveImage($member->photo) }}" alt="{{ $member->name }}" loading="lazy">
            @else
              <div class="avatar-monogram" aria-label="{{ $member->name }}">{{ $initials ?: 'A' }}</div>
            @endif
          </div>
          <div class="box wow {{ $loop->odd ? 'fadeInRight' : 'fadeInLeft' }}" data-wow-delay="0.2s">
            <div class="bg-en" aria-hidden="true">{{ $firstName }}</div>
            <div class="casket">
              @if($member->featured)
                <div style="font-size: 0.12rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--gold-warm); margin-bottom: 0.08rem;">LEADERSHIP</div>
              @endif
              <h3 class="public-title2">{{ $member->name }}</h3>
              <div class="name">{{ $member->role }}</div>
              <p class="text">{{ $member->bio }}</p>
              @if($member->email || $member->linkedin_url)
                <div class="designer-links">
                  @if($member->email)
                    <a href="mailto:{{ $member->email }}">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="1"></rect><polyline points="3 7 12 13 21 7"></polyline></svg>
                      <span>Email</span>
                    </a>
                  @endif
                  @if($member->linkedin_url)
                    <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer">
                      <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                      <span>LinkedIn</span>
                    </a>
                  @endif
                </div>
              @endif
            </div>
          </div>
        </div>
      </article>
    @empty
      <p style="text-align: center; padding: 0.8rem 0; color: #666666;">No team members listed at this time.</p>
    @endforelse

    <div class="section8" style="margin-top: 0.7rem; background-image: url('{{ $resolveImage($settings->hero_image, 'images/hero.jpg') }}');">
      <div class="w1600 flex" style="width: 90%; min-height: 2.8rem;">
        <div>
          <div class="title" style="font-size: 0.38rem; max-width: 100%;">Start a Project with Our Team</div>
          <div class="sub">Whether you are developing luxury villas, multi-unit apartments, or commercial spaces, our team is ready to execute.</div>
        </div>
        <div class="public-more">
          <a href="{{ route('contact.index') }}">Discuss Your Project</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
