<footer class="Footer">
  <div class="w1600 flex">
    <div class="left-box wow fadeInLeft" data-wow-delay="0.1s">
      <div class="foot-logo">
        <a href="{{ route('home') }}" aria-label="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
          <img src="{{ $resolveImage($settings->logo, 'images/logo.png') }}" alt="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
        </a>
      </div>

      <div class="tel">
        <div class="name">Tel / WhatsApp</div>
        <div class="text">{{ $settings->contact_phone ?? '+251 9… / +251 7…' }}</div>
        <div class="text2">
          {{ $settings->contact_address ?? 'Addis Ababa, Ethiopia' }}<br>
          {{ $settings->tagline ?? 'Design. Source. Deliver.' }}
        </div>
      </div>

      <div class="email">
        <div class="name">Email</div>
        <div class="text">
          <a href="mailto:{{ $settings->contact_email ?? 'info@adorntrading.com' }}">{{ $settings->contact_email ?? 'info@adorntrading.com' }}</a>
        </div>
      </div>

      <div class="share">
        <ul>
          <li>
            <a href="mailto:{{ $settings->contact_email ?? 'info@adorntrading.com' }}" aria-label="Email">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="1"></rect><polyline points="3 7 12 13 21 7"></polyline></svg>
            </a>
          </li>
          <li>
            <a href="{{ route('portfolio.index') }}" aria-label="Portfolio">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect></svg>
            </a>
          </li>
          <li>
            <a href="{{ route('showroom.index') }}" aria-label="Showroom">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </a>
          </li>
          <li>
            <a href="{{ route('contact.index') }}" aria-label="Request a Quote">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="right-box wow fadeInRight" data-wow-delay="0.18s">
      <div class="top-box">
        <div class="main-title">START YOUR WHOLE-HOME JOURNEY TODAY</div>
        <div class="more">
          <div class="public-more">
            <a href="{{ route('portfolio.index') }}">Explore Portfolio</a>
          </div>
          <div class="public-more">
            <a href="{{ route('contact.index') }}">Get a Free Quote</a>
          </div>
        </div>
      </div>

      <div class="foot-nav">
        <ul>
          <li>
            <div class="name"><a href="{{ route('products.index') }}">Products</a></div>
            <dl>
              @foreach(($navProducts ?? collect())->take(6) as $navProd)
                <dd><a href="{{ route('products.show', $navProd) }}">{{ $navProd->title }}</a></dd>
              @endforeach
            </dl>
          </li>
          <li>
            <div class="name"><a href="{{ route('solutions.index') }}">Solutions</a></div>
            <dl>
              @foreach(($navServices ?? collect())->take(4) as $navSrv)
                <dd><a href="{{ route('solutions.index') }}#service-{{ $navSrv->id }}">{{ $navSrv->title }}</a></dd>
              @endforeach
            </dl>
          </li>
          <li>
            <div class="name"><a href="{{ route('portfolio.index') }}">Portfolio</a></div>
            <dl>
              @foreach(($navProjects ?? collect())->take(5) as $navProj)
                <dd><a href="{{ route('portfolio.show', $navProj->slug) }}">{{ \Illuminate\Support\Str::limit($navProj->title, 26) }}</a></dd>
              @endforeach
            </dl>
          </li>
          <li>
            <div class="name"><a href="{{ route('about.index') }}">About</a></div>
            <dl>
              <dd><a href="{{ route('about.index') }}">About Company</a></dd>
              <dd><a href="{{ route('process.index') }}">How We Work</a></dd>
              <dd><a href="{{ route('team.index') }}">Team</a></dd>
              <dd><a href="{{ route('showroom.index') }}">Showroom</a></dd>
            </dl>
          </li>
          <li>
            <div class="name"><a href="{{ route('contact.index') }}">Contact</a></div>
            <dl>
              <dd><a href="{{ route('contact.index') }}">Request a Quote</a></dd>
              <dd><a href="{{ route('showroom.index') }}">Plan a Visit</a></dd>
              <dd><a href="{{ route('sitemap') }}">Sitemap</a></dd>
            </dl>
          </li>
        </ul>
      </div>

      <div class="icp">
        <div class="text">{{ $settings->footer_copyright ?? '© 2026 Adorn Trading PLC. All rights reserved.' }}</div>
        <div class="text">{{ $settings->footer_about ?? ($settings->company_name . ' — ' . ($settings->tagline ?? 'Design. Source. Deliver.')) }}</div>
      </div>
    </div>
  </div>
</footer>
