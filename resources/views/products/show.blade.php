@extends('layouts.app')

@section('title', $product->title . ' | Products | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', $product->description ?? ($product->title . ' — ' . ($settings->company_name ?? 'Adorn Trading PLC')))

@section('content')
<section class="column-banner compact">
  <img src="{{ $resolveImage($product->image, 'images/products/kitchen-cabinets.jpg') }}" alt="{{ $product->title }}">
  <div class="box">
    <div class="title wow fadeInUp" data-wow-delay="0.1s">{{ $product->title }}</div>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('products.index') }}">Products</a>
    <span class="current-loc">{{ $product->title }}</span>
  </div>
</nav>

<section class="Products-details boloni-light-bg">
  <div class="w1600">
    <!-- 6-Column Sibling Product Pill Switcher (Exact Boloni .category) -->
    <div class="category">
      <ul>
        @foreach($allProducts as $sibling)
          <li class="wow fadeInUp {{ $sibling->id === $product->id ? 'on' : '' }}" data-wow-delay="{{ ($loop->index % 6) * 0.06 }}s">
            <a href="{{ route('products.show', $sibling) }}">
              <span>{{ $sibling->title }}</span>
              <span aria-hidden="true">&rsaquo;</span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>

    <!-- Centered Editorial Heading -->
    <div class="product-editorial-head wow fadeInUp">
      <div style="font-size: 0.14rem; letter-spacing: 0.22em; color: var(--gold-warm); text-transform: uppercase; margin-bottom: 0.12rem;">
        {{ $product->category ? strtoupper($product->category) . ' · ' : '' }}COLLECTION {{ $product->number_label ?? sprintf('%02d', $product->id) }}
      </div>
      <h1 class="public-title2">{{ $product->title }}</h1>
      <p class="sub">{{ $product->description }}</p>
      @if(!empty($product->details))
        <p class="sub" style="margin-top: 0.16rem; font-size: 0.165rem; color: #444444;">{!! nl2br(e($product->details)) !!}</p>
      @endif
    </div>

    <!-- Full-Width Hero Photograph -->
    <div class="product-hero-frame wow zoomIn">
      <img src="{{ $resolveImage($product->image, 'images/products/kitchen-cabinets.jpg') }}" alt="{{ $product->title }}">
    </div>

    <!-- Architectural Procurement & Execution Highlights -->
    <div class="Dealer-section" style="padding: 0.2rem 0 0.6rem;">
      <div class="dealer-row wow fadeInUp">
        <div class="dealer-row-num">01.</div>
        <div class="dealer-row-body">
          <h3>Bespoke Specification &amp; Sampling</h3>
          <p>Review physical finishes, hardware samples, and tailored technical shop drawings at our Addis Ababa design hub before factory commitment.</p>
        </div>
      </div>
      <div class="dealer-row wow fadeInUp" data-wow-delay="0.1s">
        <div class="dealer-row-num">02.</div>
        <div class="dealer-row-body">
          <h3>Factory-Direct Global Procurement</h3>
          <p>Coordinated container consolidation, photo and video quality control before shipment, and streamlined delivery directly to your project site.</p>
        </div>
      </div>
      <div class="dealer-row wow fadeInUp" data-wow-delay="0.2s">
        <div class="dealer-row-num">03.</div>
        <div class="dealer-row-body">
          <h3>Turnkey On-Site Installation</h3>
          <p>Dedicated Ethiopian project supervision and skilled local finishing teams ensure precision assembly across residential villas, apartments, and commercial interiors.</p>
        </div>
      </div>
    </div>

    <div class="public-more-row" style="margin-top: 0.3rem;">
      <div class="public-more dark-mode">
        <a href="{{ route('contact.index') }}">Request Quotation</a>
      </div>
      <div class="public-more dark-mode">
        <a href="{{ route('products.index') }}">All Products</a>
      </div>
    </div>
  </div>
</section>
@endsection
