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
          @if(!empty($settings->social_instagram))
            <li>
              <a href="{{ $settings->social_instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="2" width="20" height="20" rx="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
              </a>
            </li>
          @endif
          @if(!empty($settings->social_linkedin))
            <li>
              <a href="{{ $settings->social_linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
              </a>
            </li>
          @endif
          @if(!empty($settings->social_facebook))
            <li>
              <a href="{{ $settings->social_facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
              </a>
            </li>
          @endif
          @if(!empty($settings->social_youtube))
            <li>
              <a href="{{ $settings->social_youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
              </a>
            </li>
          @endif
          @if(!empty($settings->social_tiktok))
            <li>
              <a href="{{ $settings->social_tiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
              </a>
            </li>
          @endif
          <li>
            <a href="mailto:{{ $settings->contact_email ?? 'info@adorntrading.com' }}" aria-label="Email">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="1"></rect><polyline points="3 7 12 13 21 7"></polyline></svg>
            </a>
          </li>
          <li>
            <a href="{{ route('showroom.index') }}" aria-label="Showroom">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="right-box wow fadeInRight" data-wow-delay="0.18s">
      <div class="top-box">
        <div class="main-title">{{ $settings->footer_cta_title ?? 'START YOUR WHOLE-HOME JOURNEY TODAY' }}</div>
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
