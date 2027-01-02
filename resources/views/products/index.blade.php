@extends('layouts.app')

@section('title', 'Products | ' . ($settings->company_name ?? 'Adorn Trading PLC'))
@section('meta_description', 'Explore our complete portfolio of architectural finishes, custom kitchen cabinets, wardrobes, tiles, sanitary ware, aluminium systems, lighting, and furniture.')

@section('content')
<section class="column-banner">
  <img src="{{ $resolveImage($settings->products_banner_image ?: ($allProducts->first()?->image ?? 'images/products/kitchen-cabinets.jpg'), 'images/products/kitchen-cabinets.jpg') }}" alt="Products">
  <div class="box">
    <h1 class="title wow fadeInUp" data-wow-delay="0.1s">{{ strtoupper($settings->products_heading ?? 'PRODUCTS') }}</h1>
    <p class="name wow fadeInUp" data-wow-delay="0.25s">{{ $settings->products_subtitle ?? 'Everything your project needs, coordinated in one place.' }}</p>
  </div>
</section>

<nav class="Location" aria-label="Breadcrumb">
  <div class="w1600 flex">
    <span class="loc-prefix">Location :</span>
    <a href="{{ route('home') }}">Home</a>
    <span class="current-loc">Products</span>
  </div>
</nav>

<section class="Products boloni-light-bg">
  <div class="w1600">
    <!-- Category / Collection Quick Tab Strip -->
    <div class="selection">
      <ul>
        <li class="{{ ($activeCategory ?? '') === '' && $search === '' ? 'on' : '' }}">
          <a href="{{ route('products.index') }}">All Collections</a>
        </li>
        @if(($categories ?? collect())->isNotEmpty())
          @foreach($categories as $cat)
            <li class="{{ ($activeCategory ?? '') === $cat ? 'on' : '' }}">
              <a href="{{ route('products.index', array_filter(['category' => $cat, 'sort' => $sort === 'alpha' ? 'alpha' : null])) }}">{{ $cat }}</a>
            </li>
          @endforeach
        @else
          @foreach($allProducts as $tabProduct)
            <li>
              <a href="{{ route('products.show', $tabProduct) }}">{{ $tabProduct->title }}</a>
            </li>
          @endforeach
        @endif
      </ul>
    </div>

    <!-- Controls Bar: Active Category + Sort Radios + Search Box -->
    <div class="controls-bar wow fadeInUp" data-wow-delay="0.1s">
      <div class="cat-heading">
        @if($search !== '')
          Search: "{{ $search }}"
        @elseif(($activeCategory ?? '') !== '')
          {{ $activeCategory }}
        @else
          All Products
        @endif
      </div>

      <div class="controls-right">
        <div class="sort-radios">
          <span>Sort by:</span>
          <a href="{{ route('products.index', array_filter(['category' => $activeCategory ?? null, 'q' => $search, 'sort' => 'order'])) }}" class="{{ $sort !== 'alpha' ? 'active' : '' }}">
            <span class="dot"></span>
            <span>Featured Order</span>
          </a>
          <a href="{{ route('products.index', array_filter(['category' => $activeCategory ?? null, 'q' => $search, 'sort' => 'alpha'])) }}" class="{{ $sort === 'alpha' ? 'active' : '' }}">
            <span class="dot"></span>
            <span>A – Z</span>
          </a>
        </div>

        <form method="GET" action="{{ route('products.index') }}" class="filter-search">
          @if(($activeCategory ?? '') !== '')
            <input type="hidden" name="category" value="{{ $activeCategory }}">
          @endif
          @if($sort === 'alpha')
            <input type="hidden" name="sort" value="alpha">
          @endif
          <input type="text" name="q" value="{{ $search }}" placeholder="Search the product..." aria-label="Search the product">
          <button type="submit" aria-label="Search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          </button>
        </form>
      </div>
    </div>

    <!-- 3-Column Boloni Product Catalog Grid -->
    <div class="list">
      <ul>
        @forelse($products as $product)
          @php
            $hasRibbon = $product->featured || ! empty($product->badge_label) || $loop->iteration <= 3;
            $ribbonText = $product->badge_label ?: ($product->number_label ?? sprintf('%02d', $loop->iteration));
          @endphp
          <li class="wow fadeInUp {{ $hasRibbon ? 'hot' : '' }}" data-wow-delay="{{ ($loop->index % 3) * 0.1 }}s">
            <div class="img">
              <a href="{{ route('products.show', $product) }}" data-badge="{{ $ribbonText }}">
                <img src="{{ $resolveImage($product->image, 'images/products/kitchen-cabinets.jpg') }}" alt="{{ $product->title }}" loading="lazy">
              </a>
            </div>
            <div class="box">
              <div class="title-space">
                <div class="title">
                  <a href="{{ route('products.show', $product) }}">{{ $product->title }}</a>
                </div>
                <span class="code">{{ $product->category ?: ($product->number_label ?? sprintf('%02d', $loop->iteration)) }}</span>
              </div>
              <p class="text">{{ $product->description }}</p>
            </div>
          </li>
        @empty
          <li style="width: 100%; text-align: center; padding: 0.8rem 0; color: #666666;">
            No products matched your search. <a href="{{ route('products.index') }}" style="color: var(--gold-warm); text-decoration: underline;">View all products</a>.
          </li>
        @endforelse
      </ul>
    </div>
  </div>
</section>
@endsection
