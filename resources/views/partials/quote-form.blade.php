<div class="Contact boloni-light-bg" id="contact">
  <div class="w1600">
    <h2 class="main-title wow fadeInUp">{{ $settings->contact_heading ?? 'Tell us what you are building.' }}</h2>
    <p class="main-name wow fadeInUp" data-wow-delay="0.12s">{{ $settings->contact_intro ?? 'Send your project type, location, drawings or material requirements. Adorn Trading PLC can coordinate the next step.' }}</p>

    <div class="contact-info-strip">
      <div class="contact-info-cell wow fadeInUp" data-wow-delay="0.1s">
        <small>Company</small>
        <b>{{ $settings->contact_company ?? $settings->company_name ?? 'Adorn Trading PLC' }}</b>
      </div>
      <div class="contact-info-cell wow fadeInUp" data-wow-delay="0.18s">
        <small>Location</small>
        <b>{{ $settings->contact_address ?? 'Addis Ababa, Ethiopia' }}</b>
      </div>
      <div class="contact-info-cell wow fadeInUp" data-wow-delay="0.26s">
        <small>Phone / WhatsApp</small>
        <b>{{ $settings->contact_phone ?? '+251 9… / +251 7…' }}</b>
      </div>
      <div class="contact-info-cell wow fadeInUp" data-wow-delay="0.34s">
        <small>Email</small>
        <a href="mailto:{{ $settings->contact_email ?? 'info@adorntrading.com' }}">{{ $settings->contact_email ?? 'info@adorntrading.com' }}</a>
      </div>
    </div>

    @if(session('quote_success'))
      <div class="form-alert success" id="quoteSuccessAlert">{{ session('quote_success') }}</div>
    @endif

    @if($errors->any())
      <div class="form-alert error">
        <strong>Please fix the following issues:</strong>
        <ul style="margin-top: 6px; padding-left: 18px;">
          @foreach($errors->all() as $error)
            <li style="list-style: disc;">{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div data-quote-feedback id="quoteAjaxMessage" style="display: none;"></div>

    <form id="quoteRequestForm" data-ajax-quote method="POST" action="{{ route('quote-requests.store') }}">
      @csrf
      <ul class="list">
        <li class="wow fadeInUp" data-wow-delay="0.15s">
          <div class="row-2">
            <input class="text" required type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Full name *" aria-label="Full name">
            <input class="text" type="text" name="company" value="{{ old('company') }}" placeholder="Company / organization" aria-label="Company or organization">
          </div>
        </li>
        <li class="wow fadeInUp" data-wow-delay="0.24s">
          <div class="row-4">
            <input class="text" required type="email" name="email" value="{{ old('email') }}" placeholder="Email address *" aria-label="Email address">
            <input class="text" required type="tel" name="phone" value="{{ old('phone') }}" placeholder="Phone / WhatsApp *" aria-label="Phone number">
            <input class="text" type="text" name="city" value="{{ old('city') }}" placeholder="City / Location (e.g. Addis Ababa)" aria-label="City or location">
            <select name="project_type" aria-label="Project type">
              <option value="">Select Project Type</option>
              <option value="Private Villa" {{ old('project_type') === 'Private Villa' ? 'selected' : '' }}>Private Villa</option>
              <option value="Apartment / Real Estate" {{ old('project_type') === 'Apartment / Real Estate' ? 'selected' : '' }}>Apartment / Real Estate</option>
              <option value="Hotel / Resort" {{ old('project_type') === 'Hotel / Resort' ? 'selected' : '' }}>Hotel / Resort</option>
              <option value="Commercial Office" {{ old('project_type') === 'Commercial Office' ? 'selected' : '' }}>Commercial Office</option>
              <option value="Showroom / Retail" {{ old('project_type') === 'Showroom / Retail' ? 'selected' : '' }}>Showroom / Retail</option>
              <option value="Other" {{ old('project_type') === 'Other' ? 'selected' : '' }}>Other Project</option>
            </select>
          </div>
        </li>
        <li class="wow fadeInUp" data-wow-delay="0.32s">
          <textarea required name="message" rows="4" placeholder="Tell us what you need — kitchen, wardrobe, tiles, sanitary ware, lighting, furniture, full interior finishing, etc. *" aria-label="Project requirements and message">{{ old('message') }}</textarea>
        </li>
      </ul>

      <div class="submit-wrap wow fadeInUp" data-wow-delay="0.4s">
        <button id="quoteSubmitBtn" class="boloni-submit-btn" type="submit">
          <span>Request a Consultation</span>
          <span aria-hidden="true">&rsaquo;</span>
        </button>
      </div>
    </form>
  </div>
</div>
