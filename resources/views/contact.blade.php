@extends('layouts.app')

@section('title', 'Contact Us | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', $settings->contact_intro ?? 'Request a consultation or free quote from Adorn Trading PLC in Addis Ababa, Ethiopia.')

@section('content')
<section class="column-banner compact">
  <img src="{{ $resolveImage($settings->contact_banner_image ?: $settings->hero_image, 'images/hero.jpg') }}" alt="Contact {{ $settings->company_name }}">
  <div class="box">
    <h1 class="title wow fadeInUp" data-wow-delay="0.1s">CONTACT US</h1>
    <p class="name wow fadeInUp" data-wow-delay="0.25s">{{ $settings->contact_kicker ?? 'Start a Project' }} · {{ $settings->contact_address ?? 'Addis Ababa, Ethiopia' }}</p>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <span class="current-loc">Contact</span>
  </div>
</nav>

@include('partials.quote-form')

@if($teamMembers->isNotEmpty())
  <section class="Dealer-section" style="background: #ffffff; padding: 0.7rem 0 0.9rem;">
    <div class="w1600">
      <div class="product-editorial-head" style="margin: 0 auto 0.35rem;">
        <h2 class="public-title2" style="font-size: 0.38rem;">PRIMARY PROJECT CONTACTS</h2>
      </div>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(3.2rem, 1fr)); gap: 0.28rem;">
        @foreach($teamMembers as $contact)
          <div class="wow fadeInUp" data-wow-delay="{{ $loop->index * 0.12 }}s" style="padding: 0.32rem; border: 1px solid #e7e5e0; background: #faf9f7;">
            <div style="font-size: 0.12rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--gold-warm);">{{ $contact->role }}</div>
            <h3 style="margin-top: 0.08rem; font-family: var(--font-display); font-size: 0.24rem; color: #111111;">{{ $contact->name }}</h3>
            @if($contact->email)
              <div style="margin-top: 0.1rem; font-size: 0.15rem;">
                <a href="mailto:{{ $contact->email }}" style="color: #555555; border-bottom: 1px solid var(--gold-warm);">{{ $contact->email }}</a>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif
@endsection
