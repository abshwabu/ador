<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#042641">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="description" content="@yield('meta_description', $settings->meta_description ?? 'Adorn Trading PLC — Global wholesale furnishing, interior finishing, procurement and project support in Addis Ababa, Ethiopia.')">
<title>@yield('title', $settings->meta_title ?? 'Adorn Trading PLC | Design. Source. Deliver.')</title>

<link rel="canonical" href="{{ url()->current() }}">

@if(!empty($settings->google_site_verification))
<meta name="google-site-verification" content="{{ $settings->google_site_verification }}">
@endif

<!-- Favicons & Brand Marks -->
<link rel="icon" type="image/x-icon" href="{{ $settings->favicon ? $resolveImage($settings->favicon) : asset('favicon.ico') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

<!-- Social & Open Graph Meta Tags -->
<meta property="og:site_name" content="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="@yield('title', $settings->meta_title ?? 'Adorn Trading PLC | Design. Source. Deliver.')">
<meta property="og:description" content="@yield('meta_description', $settings->meta_description ?? 'Adorn Trading PLC — Global wholesale furnishing, interior finishing, procurement and project support in Addis Ababa, Ethiopia.')">
<meta property="og:image" content="{{ asset('images/logo.png', true) }}">
<meta property="og:image:alt" content="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', $settings->meta_title ?? 'Adorn Trading PLC | Design. Source. Deliver.')">
<meta name="twitter:description" content="@yield('meta_description', $settings->meta_description ?? 'Adorn Trading PLC — Global wholesale furnishing, interior finishing, procurement and project support in Addis Ababa, Ethiopia.')">
<meta name="twitter:image" content="{{ asset('images/logo.png', true) }}">

<!-- Schema.org Structured Data (JSON-LD) -->
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => ['LocalBusiness', 'Organization'],
      '@id' => url('/') . '/#organization',
      'name' => $settings->company_name ?? 'Adorn Trading PLC',
      'alternateName' => [
        'Adorn Trading',
        'Adorn Trading PLC Addis Ababa',
        'Adorn Interior Finishing',
        'Adorn Ethiopia',
      ],
      'url' => url('/'),
      'logo' => [
        '@type' => 'ImageObject',
        'url' => asset('images/logo.png', true),
      ],
      'image' => asset('images/hero.jpg', true),
      'description' => $settings->meta_description ?? 'Adorn Trading PLC brings premium interior finishing, furnishing and building-material solutions to Ethiopia through local project expertise and trusted global sourcing partnerships.',
      'telephone' => $settings->contact_phone ?? '',
      'email' => $settings->contact_email ?? 'info@adorntrading.com',
      'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Addis Ababa',
        'addressRegion' => 'Addis Ababa',
        'addressCountry' => 'ET',
      ],
      'areaServed' => [
        '@type' => 'Country',
        'name' => 'Ethiopia',
      ],
      'priceRange' => '$$$',
    ],
    [
      '@type' => 'WebSite',
      '@id' => url('/') . '/#website',
      'url' => url('/'),
      'name' => $settings->company_name ?? 'Adorn Trading PLC',
      'description' => $settings->tagline ?? 'Design. Source. Deliver.',
      'publisher' => [
        '@id' => url('/') . '/#organization',
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!}
</script>

<!-- Typography: Montserrat Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&display=swap" rel="stylesheet">

<style>
:root{
  --navy:#042641;               /* Exact logo background: rgb(4, 38, 65) */
  --navy2:#083b64;              /* Complementary deeper navy hue (207°) */
  --navy-dark:#031b2e;          /* Base/footer deep navy */
  --navy-surface:#073357;       /* Card/stat/step surface on navy */
  --navy-surface-hover:#0b4270; /* Hover state for cards and controls */
  --navy-border:rgba(255,255,255,.08); /* Subtle border per Robi's guidelines */
  
  /* Logo Signature Colors */
  --amber:#f5a337;              /* Logo radiant warm amber (rgb 245, 163, 55) */
  --amber-light:#fbd572;        /* Logo light tinted amber for text on navy (AAA 10.2:1) */
  --coral:#ed9c39;              /* Logo warm sunset coral (rgb 237, 156, 57) */
  --rose:#d22f49;               /* Logo ruby / crimson rose (rgb 210, 47, 73) */
  --logo-gradient:linear-gradient(135deg, #f5a337 0%, #ed9c39 50%, #d22f49 100%);
  --logo-gradient-h:linear-gradient(90deg, #f5a337 0%, #ed9c39 50%, #d22f49 100%);
  --logo-gradient-text:linear-gradient(135deg, #f5a337 0%, #ed9c39 45%, #d22f49 100%);
  
  /* Seamless Aliases mapped to the Logo Palette */
  --gold:#ed9c39;               /* Logo coral-amber */
  --gold-bright:#f5a337;        /* Logo radiant amber CTA */
  --gold2:#fbd572;              /* Logo light tinted amber (AAA on navy) */
  --gold-dark:#b45309;          /* Logo warm bronze-amber for light backgrounds (AAA 7.1:1) */
  --coral-dark:#b84c1f;         /* Logo sunset coral for light backgrounds (AAA 7.2:1) */
  --rose-dark:#a71d32;          /* Logo ruby for light backgrounds (AAA 7.5:1) */
  
  --ink:#f3f6fa;                /* Primary heading & text (14.26:1 AAA) */
  --muted:#a4b8ce;              /* Secondary readable text (7.6:1 AAA) */
  --cream:#f8fafc;              /* Crisp light/white section background (replaces light navy) */
  --white:#fff;
  --line:rgba(255,255,255,.1);  /* Line dividers */
  --shadow:0 20px 60px rgba(0,0,0,.35);
  --radius:22px;

  /* High-Contrast Light / White Section Design System (per Robi's guidelines) */
  --light-bg:#f8fafc;           /* Subtle off-white (prevents halation) */
  --light-surface:#ffffff;      /* Pure white cards on light background */
  --light-border:rgba(4,38,65,.09);
  --light-border-hover:rgba(237,156,57,.38);
  --light-ink:#042641;          /* Deep navy heading & text on white (14.3:1 AAA) */
  --light-muted:#475569;        /* Secondary readable text on white (7.2:1 AAA) */
  --light-shadow:0 4px 20px rgba(4,38,65,.06);
  --light-shadow-hover:0 14px 34px rgba(237,156,57,.12);
}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;font-family:'Montserrat',ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:var(--ink);background:var(--navy);line-height:1.6}
button,input,textarea,select{font-family:inherit}
a{text-decoration:none;color:inherit}
img{max-width:100%;display:block}
.container{width:min(1180px,92%);margin:auto}

/* Navigation (Floating Island Navbar) */
.nav{
  position:fixed;
  top:16px;
  left:50%;
  transform:translateX(-50%);
  width:min(1220px,calc(100% - 32px));
  z-index:1000;
  background:rgba(4,38,65,.88);
  backdrop-filter:blur(20px) saturate(160%);
  -webkit-backdrop-filter:blur(20px) saturate(160%);
  border:1px solid rgba(255,255,255,.14);
  border-radius:24px;
  box-shadow:0 16px 40px -10px rgba(4,38,65,.32), 0 6px 18px rgba(0,0,0,.18), inset 0 1px 0 rgba(255,255,255,.18);
  transition:top .3s cubic-bezier(0.16,1,0.3,1), background .3s ease, border-color .3s ease, box-shadow .3s ease;
}
.nav.nav-scrolled{
  top:12px;
  background:rgba(4,38,65,.95);
  border-color:rgba(237,156,57,.35);
  box-shadow:0 22px 50px -8px rgba(0,0,0,.5), 0 8px 24px rgba(0,0,0,.22), inset 0 1px 0 rgba(255,255,255,.2);
}
.nav-inner{
  width:100% !important;
  max-width:100% !important;
  margin:0 !important;
  padding:0 24px;
  height:72px;
  min-height:72px;
  display:flex;
  align-items:center;
  justify-content:space-between;
}
.brand{display:flex;align-items:center;gap:12px;font-weight:800;letter-spacing:.06em}
.brand img{height:46px;width:auto;max-width:180px;object-fit:contain;background:transparent;transition:transform .2s ease}
.brand:hover img{transform:scale(1.02)}
.brand span{font-size:15px;color:#fff;white-space:nowrap}
.nav-links{display:flex;gap:22px;align-items:center;font-size:14px;font-weight:650}
.nav-links a{color:var(--muted);transition:color .2s ease;position:relative;padding:6px 0}
.nav-links a:hover, .nav-links a.active{color:var(--amber-light)}
.nav-links a.active::after{content:"";position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--logo-gradient-h);border-radius:2px}
.nav .nav-cta{padding:10px 20px;font-size:13.5px;font-weight:800;border-radius:999px;background:var(--logo-gradient-h);color:#042641;box-shadow:0 4px 16px rgba(237,156,57,.28);border:none}
.nav .nav-cta:hover{filter:brightness(1.08);color:#042641;transform:translateY(-1px);box-shadow:0 8px 24px rgba(237,156,57,.45)}
.btn{display:inline-flex;align-items:center;justify-content:center;padding:13px 20px;border-radius:999px;font-weight:750;font-size:14px;border:1px solid transparent;cursor:pointer;transition:.25s}
.btn-gold{background:var(--logo-gradient-h);color:#042641;font-weight:800;box-shadow:0 8px 22px rgba(237,156,57,.3)}
.btn-gold:hover{transform:translateY(-2px);filter:brightness(1.08);box-shadow:0 12px 28px rgba(237,156,57,.45)}
.btn-dark{background:var(--navy-surface);color:#fff;border:1px solid rgba(255,255,255,.18)}
.btn-dark:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent}
.btn-outline{border-color:rgba(237,156,57,.5);color:var(--amber-light)}
.btn-outline:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent}
.menu{display:none;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);font-size:22px;width:42px;height:42px;border-radius:12px;color:#fff;cursor:pointer;align-items:center;justify-content:center;transition:all .2s ease}
.menu:hover{background:rgba(237,156,57,.2);border-color:var(--amber);color:var(--amber)}

/* Shared Sections & Typography */
.kicker{display:inline-flex;gap:10px;align-items:center;color:var(--amber-light);font-weight:800;letter-spacing:.18em;font-size:12px;text-transform:uppercase}
.kicker::before{content:"";width:18px;height:3px;border-radius:2px;background:var(--logo-gradient-h);display:inline-block;flex-shrink:0}
.section{padding:100px 0;position:relative}
section[id]{scroll-margin-top:100px}
.section.alt{
  background:var(--light-bg);
  color:var(--light-ink);
  position:relative;
  padding:125px 0;
  overflow:hidden;
}
.section.alt .container{
  position:relative;
  z-index:2;
}

/* Elegant Architectural Wave Transitions between Navy and White */
.section.alt::before{
  content:"";
  position:absolute;
  top:0;
  left:0;
  right:0;
  height:56px;
  background-repeat:no-repeat;
  background-size:100% 100%;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 70' preserveAspectRatio='none'%3E%3Cpath fill='rgba(237,156,57,0.30)' d='M0,0 L0,42 C380,72 740,12 1100,48 C1280,64 1390,52 1440,34 L1440,0 Z'/%3E%3Cpath fill='%23042641' d='M0,0 L0,32 C360,64 720,2 1080,36 C1260,52 1380,40 1440,24 L1440,0 Z'/%3E%3C/svg%3E");
  pointer-events:none;
  z-index:1;
}

.section.alt::after{
  content:"";
  position:absolute;
  bottom:0;
  left:0;
  right:0;
  height:56px;
  background-repeat:no-repeat;
  background-size:100% 100%;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 70' preserveAspectRatio='none'%3E%3Cpath fill='rgba(237,156,57,0.30)' d='M0,70 L0,20 C360,-8 740,48 1100,14 C1280,-2 1390,20 1440,26 L1440,70 Z'/%3E%3Cpath fill='%23042641' d='M0,70 L0,30 C360,2 720,58 1080,24 C1260,8 1380,32 1440,38 L1440,70 Z'/%3E%3C/svg%3E");
  pointer-events:none;
  z-index:1;
}
.section-head{max-width:760px;margin-bottom:42px}
.section-head h2{font-family:'Montserrat',sans-serif;font-weight:800;letter-spacing:-0.02em;font-size:44px;line-height:1.15;color:#fff;margin:10px 0 14px}
.section-head p{color:var(--muted);font-size:17px}

/* ==========================================================================
   High-Contrast Light / White Sections (Per Robi's Design Best Practice)
   ========================================================================== */
.section.alt .section-head h2{color:var(--light-ink)}
.section.alt .section-head p{color:var(--light-muted)}
.section.alt .kicker{color:var(--coral-dark)}
.section.alt .kicker:before{background:var(--logo-gradient-h)}

/* About in Light Sections */
.section.alt .about-image{border:4px solid #ffffff;box-shadow:0 20px 45px rgba(4,38,65,.12)}

/* Solutions & Services in Light Sections */
.section.alt .service-card{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow)}
.section.alt .service-card:hover{transform:translateY(-4px);border-color:var(--light-border-hover);box-shadow:var(--light-shadow-hover)}
.section.alt .service-icon{background:linear-gradient(135deg,rgba(245,163,55,.18),rgba(210,47,73,.12));color:var(--coral-dark);border:1px solid rgba(237,156,57,.25)}
.section.alt .service-title{color:var(--light-ink)}
.section.alt .service-desc{color:var(--light-muted)}
.section.alt .partner-card{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow);color:var(--light-ink)}
.section.alt .partner-card h3{color:var(--light-ink)}
.section.alt .partner-card p{color:var(--light-muted)}

/* Team in Light Sections */
.section.alt .team-card{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow)}
.section.alt .team-card:hover{transform:translateY(-5px);border-color:var(--light-border-hover);box-shadow:var(--light-shadow-hover)}
.section.alt .team-role{color:var(--coral-dark)}
.section.alt .team-name{color:var(--light-ink)}
.section.alt .team-bio{color:var(--light-muted)}
.section.alt .team-meta{border-top:1px solid rgba(4,38,65,.08)}
.section.alt .team-meta a{color:var(--coral-dark)}
.section.alt .team-meta a:hover{color:var(--navy)}

/* Project Cards & Content in Light Sections */
.section.alt .project-card{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow)}
.section.alt .project-card:hover{transform:translateY(-6px);border-color:var(--light-border-hover);box-shadow:var(--light-shadow-hover)}
.section.alt .project-category{color:var(--coral-dark)}
.section.alt .project-title a{color:var(--light-ink)}
.section.alt .project-title a:hover{color:var(--coral-dark)}
.section.alt .project-excerpt{color:var(--light-muted)}
.section.alt .project-meta{border-top:1px solid rgba(4,38,65,.08);color:var(--light-muted)}
.section.alt .project-link{color:var(--coral-dark)}
.section.alt .project-link:hover{color:var(--navy)}
.section.alt .project-content-wrap{color:var(--light-muted)}
.section.alt .project-content-wrap h2{color:var(--light-ink) !important}
.section.alt .related-card{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow)}
.section.alt .related-card:hover{transform:translateY(-4px);border-color:var(--light-border-hover);box-shadow:var(--light-shadow-hover)}
.section.alt .related-category{color:var(--coral-dark)}
.section.alt .related-title{color:var(--light-ink)}
.section.alt .related-title a{color:var(--light-ink)}
.section.alt .related-title a:hover{color:var(--coral-dark)}

/* Products in Light Sections */
.section.alt .products .product{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow)}
.section.alt .products .product:hover{transform:translateY(-6px);border-color:var(--light-border-hover);box-shadow:var(--light-shadow-hover)}
.section.alt .product h3{color:var(--light-ink)}
.section.alt .product p{color:var(--light-muted)}
.section.alt .product .number{color:var(--coral-dark)}

/* Process Steps in Light Sections */
.section.alt .process .step{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow);transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
.section.alt .process .step:hover{transform:translateY(-4px);border-color:var(--light-border-hover);box-shadow:var(--light-shadow-hover)}
.section.alt .step b{color:var(--coral-dark)}
.section.alt .step h3{color:var(--light-ink)}
.section.alt .step p{color:var(--light-muted)}

/* Stats in Light Sections */
.section.alt .stats .stat{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow);transition:transform .25s ease,box-shadow .25s ease}
.section.alt .stats .stat:hover{transform:translateY(-3px);box-shadow:var(--light-shadow-hover)}
.section.alt .stats .stat b{color:var(--light-ink)}
.section.alt .stats .stat span{color:var(--light-muted)}

/* Contact & Forms in Light Sections */
.section.alt .contact-card{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow)}
.section.alt .contact-item{border-bottom:1px solid rgba(4,38,65,.08)}
.section.alt .contact-item small{color:var(--coral-dark)}
.section.alt .contact-item b{color:var(--light-ink)}
.section.alt .contact-item span,.section.alt .contact-item p{color:var(--light-muted)}
.section.alt .contact-item a{color:var(--light-ink)}
.section.alt .contact-item a:hover{color:var(--coral-dark)}
.section.alt input,.section.alt textarea,.section.alt select{background:#ffffff;color:var(--light-ink);border:1px solid rgba(4,38,65,.18);transition:border-color .2s ease,box-shadow .2s ease}
.section.alt select option{background:#ffffff;color:var(--light-ink)}
.section.alt input::placeholder,.section.alt textarea::placeholder{color:#7b90a6}
.section.alt input:focus,.section.alt textarea:focus,.section.alt select:focus{border-color:var(--coral);box-shadow:0 0 0 3px rgba(237,156,57,.22);outline:none}
.section.alt #quoteSuccessAlert{color:#065f46;background:rgba(16,185,129,.12);border-color:#10b981}
.section.alt #quoteAjaxMessage{color:#065f46}

/* Project Gallery Showcase (e.g. portfolio detail) in Light Sections */
.section.alt .project-gallery-item{background:var(--light-surface);border:1px solid var(--light-border);box-shadow:var(--light-shadow)}
.section.alt .project-gallery-item:hover{transform:translateY(-5px);border-color:var(--light-border-hover);box-shadow:var(--light-shadow-hover)}
.section.alt .project-gallery-info{background:var(--light-surface);border-top:1px solid var(--light-border)}
.section.alt .project-gallery-caption{color:var(--light-ink)}
.section.alt .project-gallery-counter{color:var(--coral-dark)}

/* Buttons & Checks in Light Sections */
.section.alt .btn-dark{background:var(--navy);color:#fff;border-color:var(--navy)}
.section.alt .btn-dark:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent}
.section.alt .btn-outline{border-color:var(--navy);color:var(--navy)}
.section.alt .btn-outline:hover{background:var(--navy);color:#fff}
.section.alt .check i{background:linear-gradient(135deg,rgba(245,163,55,.18),rgba(210,47,73,.14));color:var(--coral-dark);border:1px solid rgba(237,156,57,.3)}
.section.alt .check b{color:var(--light-ink)}
.section.alt .check span{color:var(--light-muted)}

/* Page Hero for Subpages */
.page-hero{
  padding:170px 0 70px;
  background:
    radial-gradient(circle at 80% 20%,rgba(237,156,57,.12),transparent 35%),
    linear-gradient(180deg,#042641 0%,#031c30 100%);
  text-align:center;
}
.page-hero h1{font-family:'Montserrat',sans-serif;font-weight:850;letter-spacing:-0.03em;font-size:clamp(40px,5vw,64px);line-height:1.1;color:#fff;margin:14px 0}
.page-hero p{font-size:18px;color:var(--muted);max-width:720px;margin:0 auto 24px}

/* Breadcrumbs */
.breadcrumbs{
  font-size:13px;
  font-weight:600;
  color:var(--muted);
  margin-bottom:20px;
  display:flex;
  align-items:center;
  gap:8px;
  flex-wrap:wrap;
}
.breadcrumbs a{color:var(--muted)}
.breadcrumbs a:hover{color:var(--gold2)}

/* Home Hero (Deep Navy Background) */
.hero{
  padding:170px 0 120px;
  background:
    radial-gradient(circle at 85% 20%,rgba(245,163,55,.14),transparent 45%),
    radial-gradient(circle at 12% 75%,rgba(210,47,73,.10),transparent 40%),
    linear-gradient(180deg,#042641 0%,#031c30 100%);
  position:relative;
  overflow:hidden;
  color:var(--ink);
}
.hero .container{
  position:relative;
  z-index:2;
}

.hero::after{
  display:none;
}

.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.hero-logo-wrap{display:block;margin-bottom:24px}
.hero-secondary-logo{display:block;width:100%;max-width:500px;height:auto;max-height:160px;object-fit:contain;object-position:left center;filter:drop-shadow(0 6px 18px rgba(0,0,0,.35));transition:transform .3s ease}
.hero-secondary-logo:hover{transform:scale(1.02)}
.hero-grid{display:grid;grid-template-columns:1.02fr .98fr;gap:54px;align-items:center}
.hero .kicker{color:var(--amber-light)}
.hero .kicker:before{background:var(--logo-gradient-h)}
.hero h1{font-family:'Montserrat',sans-serif;font-weight:850;letter-spacing:-0.03em;font-size:clamp(44px,5.8vw,76px);line-height:1.05;color:#fff;margin:18px 0}
.hero h1 span{background:var(--logo-gradient-text);-webkit-background-clip:text;-webkit-text-fill-color:transparent;display:inline-block}
.hero p{font-size:18px;color:var(--muted);max-width:650px}
.hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
.hero .btn-gold{background:var(--logo-gradient-h);color:#042641;font-weight:800;box-shadow:0 8px 24px rgba(237,156,57,.32)}
.hero .btn-gold:hover{filter:brightness(1.08);transform:translateY(-2px);box-shadow:0 12px 28px rgba(237,156,57,.45)}
.hero .btn-dark{background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.18);box-shadow:0 6px 20px rgba(0,0,0,.25)}
.hero .btn-dark:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent;transform:translateY(-2px)}
.hero-card{border-radius:28px;overflow:hidden;box-shadow:var(--shadow);border:4px solid rgba(255,255,255,.12);position:relative;background:#031b2e}
.hero-card img{aspect-ratio:1.15/1;object-fit:cover}
.hero-badge{position:absolute;left:20px;bottom:20px;background:rgba(4,38,65,.94);color:#fff;padding:16px 18px;border-radius:16px;max-width:260px;border:1px solid rgba(255,255,255,.18);border-left:3px solid var(--amber);backdrop-filter:blur(10px);box-shadow:0 12px 30px rgba(0,0,0,.35)}
.hero-badge strong{display:block;color:var(--amber-light);font-size:13px;margin-bottom:3px}

/* Stats (Hero Feature Cards on Navy) */
.hero .stats{display:grid;grid-template-columns:repeat(2,1fr);gap:18px;margin-top:36px}
.hero .stat{padding:22px 24px;min-height:86px;border:1px solid var(--navy-border);border-radius:20px;background:var(--navy-surface);box-shadow:0 8px 24px rgba(0,0,0,.25);display:flex;align-items:center;gap:16px;transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease;position:relative}
.hero .stat:hover{transform:translateY(-3px);border-color:rgba(237,156,57,.45);box-shadow:0 16px 36px rgba(0,0,0,.35)}
.hero .stat-icon{width:38px;height:38px;min-width:38px;border-radius:12px;background:rgba(237,156,57,.15);color:var(--amber-light);border:1px solid rgba(237,156,57,.25);display:flex;align-items:center;justify-content:center;transition:background .25s ease,color .25s ease,transform .25s ease}
.hero .stat:hover .stat-icon{background:var(--logo-gradient-h);color:#042641;transform:scale(1.08)}
.hero .stat span,.hero .stat-text{color:#ffffff;font-size:16px;font-weight:700;line-height:1.35;letter-spacing:-0.01em}

/* Default / Dark Stats */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:36px}
.stat{padding:25px;border:1px solid var(--navy-border);border-radius:18px;background:var(--navy-surface);transition:transform .25s ease,border-color .25s ease}
.stat:hover{border-color:rgba(237,156,57,.3);transform:translateY(-3px)}
.stat b{display:block;font-size:28px;color:#fff}
.stat span{color:var(--muted);font-size:13px}

/* Products */
.products{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
.product{border-radius:20px;overflow:hidden;background:var(--navy-surface);border:1px solid var(--navy-border);box-shadow:0 8px 24px rgba(0,0,0,.18);transition:transform .3s ease,box-shadow .3s ease,border-color .3s ease;display:flex;flex-direction:column}
.product:hover{transform:translateY(-6px);box-shadow:0 16px 36px rgba(0,0,0,.35);border-color:rgba(237,156,57,.4)}
.product-img-wrap{position:relative;width:100%;aspect-ratio:16/11;overflow:hidden;background:#031b2e}
.product-img-wrap img{width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
.product:hover .product-img-wrap img{transform:scale(1.06)}
.product-number{position:absolute;top:12px;left:12px;background:rgba(4,38,65,.88);backdrop-filter:blur(8px);border:1px solid rgba(237,156,57,.35);color:var(--amber-light);padding:4px 10px;border-radius:10px;font-size:11px;font-weight:800;letter-spacing:.12em}
.product-body{padding:20px 22px 24px;flex:1;display:flex;flex-direction:column}
.product h3{margin:0 0 8px;font-size:18px;font-weight:750;color:#fff;line-height:1.3}
.product p{color:var(--muted);font-size:13.5px;line-height:1.55;margin:0}
.number{color:var(--amber-light);font-size:12px;font-weight:800;letter-spacing:.15em;margin-bottom:8px}

/* About */
.about-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:60px;align-items:center}
.about-image{border-radius:24px;overflow:hidden;box-shadow:var(--shadow);border:4px solid rgba(255,255,255,.1)}
.about-image img{aspect-ratio:1.1/1;object-fit:cover;object-position:left center}
.checks{display:grid;gap:14px;margin-top:25px}
.check{display:flex;gap:12px;align-items:flex-start}
.check i{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(135deg,rgba(245,163,55,.22),rgba(210,47,73,.18));color:var(--amber-light);font-style:normal;font-weight:900;border:1px solid rgba(237,156,57,.3)}
.check b{color:#fff}
.check span{color:var(--muted)}

/* Process */
.process{display:grid;grid-template-columns:repeat(5,1fr);gap:12px}
.step{background:var(--navy-surface);border:1px solid var(--navy-border);border-radius:18px;padding:22px;transition:transform .25s ease,border-color .25s ease}
.step:hover{border-color:rgba(237,156,57,.35);transform:translateY(-3px)}
.step b{display:block;color:var(--amber-light);font-size:12px;letter-spacing:.12em;margin-bottom:8px}
.step h3{margin:0 0 8px;color:#fff;font-size:17px}
.step p{font-size:13px;color:var(--muted);margin:0}

/* Partner / Solutions */
.service-card{padding:24px;border:1px solid var(--navy-border);border-radius:20px;background:var(--navy-surface);box-shadow:0 4px 20px rgba(0,0,0,.25);transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
.service-card:hover{transform:translateY(-4px);box-shadow:var(--shadow);border-color:rgba(237,156,57,.35)}
.service-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,rgba(245,163,55,.18),rgba(210,47,73,.15));color:var(--amber-light);border:1px solid rgba(237,156,57,.25);display:flex;align-items:center;justify-content:center;margin-bottom:14px}
.service-title{margin:0 0 8px;color:#fff;font-size:18px;font-weight:750}
.service-desc{margin:0;font-size:14px;color:var(--muted);line-height:1.55}
.partner{display:grid;grid-template-columns:1fr;gap:30px;align-items:center}
.partner-card{padding:38px 42px;border-radius:24px;background:var(--navy-surface);border:1px solid var(--navy-border);color:#fff;box-shadow:var(--shadow);margin-bottom:30px}
.partner-card h3{font-family:'Montserrat',sans-serif;font-weight:800;letter-spacing:-0.02em;font-size:30px;margin:0 0 10px;color:#fff}
.partner-card p{color:var(--muted);font-size:16px;line-height:1.6;margin:0;max-width:760px}
.partner-card-inner{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:24px}

/* Quote & CTA */
.quote{
  background:
    radial-gradient(circle at 88% 18%,rgba(245,163,55,.18),transparent 45%),
    radial-gradient(circle at 12% 82%,rgba(210,47,73,.12),transparent 40%),
    linear-gradient(135deg,#042641,#073357);
  border:1px solid rgba(237,156,57,.25);
  color:#fff;
  border-radius:28px;
  padding:55px;
}
.quote h2{font-family:'Montserrat',sans-serif;font-weight:800;letter-spacing:-0.02em;font-size:42px;line-height:1.15;margin:0 0 14px;color:#fff}
.quote p{color:var(--muted);max-width:720px}
.cta-banner{
  background:
    radial-gradient(circle at 85% 15%,rgba(245,163,55,.22),transparent 45%),
    radial-gradient(circle at 15% 85%,rgba(210,47,73,.14),transparent 40%),
    linear-gradient(135deg,#042641,#073357);
  border:1px solid rgba(237,156,57,.28);
  color:#fff;
  border-radius:28px;
  padding:50px 36px;
  text-align:center;
  margin-top:60px;
}
.cta-banner h2{font-family:'Montserrat',sans-serif;font-weight:800;letter-spacing:-0.02em;font-size:36px;margin:0 0 12px;color:#fff}
.cta-banner p{color:var(--muted);max-width:620px;margin:0 auto 24px}

/* Gallery Slideshow & Showcase */
.gallery-grid{display:grid;grid-template-columns:1.35fr .65fr;gap:20px;align-items:stretch}
.gallery-main{position:relative;overflow:hidden;border-radius:24px;background:#031b2e;border:1px solid var(--navy-border);box-shadow:var(--shadow);height:530px;cursor:pointer;user-select:none}
.gallery-slides{position:relative;width:100%;height:100%}
.gallery-slide{position:absolute;inset:0;opacity:0;visibility:hidden;transition:opacity .6s cubic-bezier(0.16,1,0.3,1),transform .6s cubic-bezier(0.16,1,0.3,1);transform:scale(1.02);z-index:1}
.gallery-slide.active{opacity:1;visibility:visible;transform:scale(1);z-index:2}
.gallery-slide img{width:100%;height:100%;object-fit:cover;transition:transform .5s cubic-bezier(0.16,1,0.3,1);display:block}
.gallery-main:hover .gallery-slide.active img{transform:scale(1.03)}
.gallery-slide:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(4,38,65,0.05) 0%,rgba(4,38,65,0.35) 45%,rgba(4,38,65,0.92) 100%);pointer-events:none}

.slide-info{position:absolute;z-index:3;left:32px;bottom:30px;right:130px;color:#fff;pointer-events:none}
.slide-kicker{display:inline-block;color:var(--amber-light);font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;margin-bottom:8px;text-shadow:0 2px 8px rgba(0,0,0,.6)}
.slide-title{font-family:'Montserrat',sans-serif;font-weight:800;letter-spacing:-0.02em;font-size:30px;color:#fff;margin:0 0 8px;line-height:1.2;text-shadow:0 2px 10px rgba(0,0,0,.7)}
.slide-desc{font-size:14px;color:rgba(248,250,252,.9);line-height:1.5;margin:0;max-width:560px;text-shadow:0 1px 6px rgba(0,0,0,.6)}

.slide-expand-pill{position:absolute;top:20px;right:20px;z-index:5;background:rgba(4,38,65,.85);backdrop-filter:blur(10px);border:1px solid rgba(237,156,57,.45);color:#fff;font-size:12px;font-weight:700;letter-spacing:.06em;padding:8px 16px;border-radius:999px;display:inline-flex;align-items:center;gap:8px;cursor:pointer;transition:all .25s ease;box-shadow:0 4px 14px rgba(0,0,0,.25)}
.slide-expand-pill:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent;transform:translateY(-2px)}
.slide-expand-pill svg{width:14px;height:14px}

.gallery-nav-btn{position:absolute;top:50%;transform:translateY(-50%);z-index:5;width:46px;height:46px;border-radius:50%;background:rgba(4,38,65,.75);backdrop-filter:blur(8px);border:1px solid rgba(237,156,57,.4);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .25s cubic-bezier(0.16,1,0.3,1);box-shadow:0 4px 16px rgba(0,0,0,.3)}
.gallery-nav-btn:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent;transform:translateY(-50%) scale(1.08)}
.gallery-nav-btn.prev{left:18px}
.gallery-nav-btn.next{right:18px}
.gallery-nav-btn svg{width:20px;height:20px}

.gallery-controls-bar{position:absolute;bottom:24px;right:28px;z-index:5;display:flex;align-items:center;gap:12px}
.gallery-dots{display:flex;gap:8px}
.gallery-dot{width:28px;height:4px;border-radius:2px;background:rgba(255,255,255,.3);border:none;cursor:pointer;transition:all .3s ease;padding:0}
.gallery-dot.active{background:var(--logo-gradient-h);width:44px}
.gallery-counter{color:var(--amber-light);font-size:13px;font-weight:800;letter-spacing:.08em}

/* Gallery Side Thumbnails */
.gallery-side{display:flex;flex-direction:column;gap:16px;justify-content:space-between}
.gallery-card{position:relative;overflow:hidden;border-radius:20px;background:#031b2e;border:1px solid var(--navy-border);height:162px;cursor:pointer;transition:all .3s cubic-bezier(0.16,1,0.3,1);box-shadow:var(--shadow)}
.gallery-card img{width:100%;height:100%;object-fit:cover;transition:transform .4s ease;display:block}
.gallery-card:hover img{transform:scale(1.05)}
.gallery-card:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(4,38,65,0.1) 0%,rgba(4,38,65,0.85) 100%);pointer-events:none}
.gallery-card.active{border:2px solid var(--amber);box-shadow:0 0 20px rgba(245,163,55,.28);transform:translateX(-4px)}
.gallery-card .card-info{position:absolute;z-index:2;left:18px;bottom:14px;right:18px;color:#fff}
.gallery-card .card-caption{display:block;color:var(--amber-light);font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:3px}
.gallery-card .card-title{display:block;font-size:16px;font-weight:750;color:#fff;line-height:1.25}
.gallery-card .card-active-tag{position:absolute;top:12px;right:12px;z-index:2;font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:3px 8px;border-radius:999px;background:var(--logo-gradient-h);color:#042641;display:none}
.gallery-card.active .card-active-tag{display:inline-block}

/* Lightbox Modal */
.gallery-modal{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;padding:24px;opacity:0;visibility:hidden;transition:opacity .3s cubic-bezier(0.16,1,0.3,1),visibility .3s}
.gallery-modal.show{opacity:1;visibility:visible}
.gallery-modal-backdrop{position:absolute;inset:0;background:rgba(3,20,36,.94);backdrop-filter:blur(14px)}
.gallery-modal-dialog{position:relative;z-index:2;width:100%;max-width:1080px;max-height:90vh;background:#042641;border:1px solid rgba(237,156,57,.35);border-radius:26px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.5);display:flex;flex-direction:column;transform:scale(.95);transition:transform .3s cubic-bezier(0.16,1,0.3,1)}
.gallery-modal.show .gallery-modal-dialog{transform:scale(1)}
.gallery-modal-close{position:absolute;top:18px;right:20px;z-index:10;width:40px;height:40px;border-radius:50%;background:rgba(4,38,65,.8);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:24px;line-height:1;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s ease}
.gallery-modal-close:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent;transform:rotate(90deg)}
.modal-nav-btn{position:absolute;top:50%;transform:translateY(-50%);z-index:10;width:44px;height:44px;border-radius:50%;background:rgba(4,38,65,.85);backdrop-filter:blur(8px);border:1px solid rgba(237,156,57,.4);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s ease}
.modal-nav-btn:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent}
.modal-nav-btn.prev{left:16px}
.modal-nav-btn.next{right:16px}
.modal-layout{display:grid;grid-template-columns:1.15fr .85fr;min-height:520px;max-height:calc(90vh - 40px);overflow-y:auto}
.modal-media{position:relative;background:#021422;display:flex;align-items:center;justify-content:center;overflow:hidden}
.modal-media img{width:100%;height:100%;object-fit:cover;max-height:600px;display:block}
.modal-counter-tag{position:absolute;bottom:20px;left:20px;background:rgba(4,38,65,.85);border:1px solid rgba(237,156,57,.35);color:var(--amber-light);font-size:12px;font-weight:800;letter-spacing:.1em;padding:4px 12px;border-radius:999px}
.modal-content{padding:44px 38px;display:flex;flex-direction:column;overflow-y:auto;background:#042641}
.modal-kicker{color:var(--amber-light);font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;margin-bottom:8px}
.modal-title{font-family:'Montserrat',sans-serif;font-weight:800;letter-spacing:-0.02em;font-size:32px;color:#fff;margin:0 0 12px;line-height:1.2}
.modal-desc{font-size:15px;color:var(--muted);line-height:1.6;margin-bottom:20px}
.modal-divider{height:1px;background:rgba(255,255,255,.1);margin-bottom:22px}
.modal-section-label{color:var(--amber-light);font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:10px}
.modal-explanation{font-size:15px;color:#f1f5f9;line-height:1.75;margin:0 0 24px;background:rgba(3,27,46,.6);padding:18px 20px;border-radius:14px;border:1px solid rgba(255,255,255,.08)}
.modal-highlights{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:28px}
.highlight-tag{font-size:11px;font-weight:700;color:#cbd5e1;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);padding:5px 12px;border-radius:999px}
.modal-actions{margin-top:auto;padding-top:10px}

@media(max-width:900px){
  .gallery-grid{grid-template-columns:1fr;gap:16px}
  .gallery-main{height:420px}
  .gallery-side{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
  .gallery-card{height:140px}
  .gallery-card.active{transform:none;border-width:2px}
  .modal-layout{grid-template-columns:1fr;max-height:82vh}
  .modal-media{height:280px}
  .modal-content{padding:26px 22px}
  .modal-title{font-size:24px}
  .modal-nav-btn{display:none}
}
@media(max-width:600px){
  .gallery-side{grid-template-columns:1fr}
  .slide-info{right:20px;left:20px;bottom:65px}
  .slide-title{font-size:22px}
  .gallery-controls-bar{bottom:16px;right:18px}
  .slide-expand-pill{top:14px;right:14px;padding:6px 12px;font-size:11px}
}

/* Team */
.team-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.team-card{background:var(--navy-surface);border:1px solid var(--navy-border);border-radius:20px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.25);transition:transform .25s ease,box-shadow .25s ease;display:flex;flex-direction:column;position:relative}
.team-card:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
.team-featured-badge{position:absolute;top:16px;right:16px;z-index:2;background:var(--logo-gradient-h);color:#042641;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;padding:4px 10px;border-radius:999px}
.team-img-wrap{position:relative;width:100%;aspect-ratio:1/1;background:linear-gradient(135deg,var(--navy),var(--navy-surface));overflow:hidden}
.team-img-wrap img{width:100%;height:100%;object-fit:cover}
.team-avatar-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-family:'Montserrat',sans-serif;font-size:54px;font-weight:800;color:var(--amber-light);background:linear-gradient(145deg,var(--navy),var(--navy-surface))}
.team-body{padding:26px;flex:1;display:flex;flex-direction:column}
.team-role{color:var(--amber-light);font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:6px}
.team-name{color:#fff;font-size:20px;font-weight:750;margin:0 0 10px;line-height:1.25}
.team-bio{color:var(--muted);font-size:14px;line-height:1.6;margin:0 0 18px;flex:1}
.team-meta{display:flex;gap:14px;align-items:center;margin-top:auto;padding-top:16px;border-top:1px solid var(--line);font-size:13px}
.team-meta a{color:var(--amber-light);font-weight:600;display:inline-flex;align-items:center;gap:6px}
.team-meta a:hover{color:var(--coral)}

/* Portfolio */
.portfolio-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:30px}
.project-card{background:var(--navy-surface);border:1px solid var(--navy-border);border-radius:22px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.25);transition:transform .3s ease,box-shadow .3s ease;display:flex;flex-direction:column;position:relative}
.project-card:hover{transform:translateY(-6px);box-shadow:var(--shadow)}
.project-img-wrap{position:relative;width:100%;aspect-ratio:16/10;background:linear-gradient(135deg,var(--navy),var(--navy-surface));overflow:hidden}
.project-img-wrap img{width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
.project-card:hover .project-img-wrap img{transform:scale(1.04)}
.project-badge{position:absolute;top:16px;left:16px;z-index:2;background:rgba(4,38,65,.9);backdrop-filter:blur(8px);color:#fff;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;padding:5px 12px;border-radius:999px;border:1px solid rgba(255,255,255,.2)}
.project-featured{position:absolute;top:16px;right:16px;z-index:2;background:var(--logo-gradient-h);color:#042641;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;padding:5px 12px;border-radius:999px}
.project-body{padding:26px;flex:1;display:flex;flex-direction:column}
.project-category{color:var(--amber-light);font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:8px}
.project-title{color:#fff;font-family:'Montserrat',sans-serif;font-size:22px;font-weight:800;letter-spacing:-0.01em;margin:0 0 12px;line-height:1.25}
.project-title a{color:#fff}
.project-title a:hover{color:var(--coral)}
.project-excerpt{color:var(--muted);font-size:14px;line-height:1.6;margin:0 0 20px;flex:1}
.project-meta{display:flex;justify-content:space-between;align-items:center;margin-top:auto;padding-top:16px;border-top:1px solid var(--line);font-size:13px;color:var(--muted)}
.project-link{display:inline-flex;align-items:center;gap:6px;font-weight:750;color:var(--amber-light);font-size:13px;transition:color .2s ease}
.project-link:hover{color:var(--coral)}

/* Project Detail */
.project-hero{padding:160px 0 45px;background:radial-gradient(circle at 80% 20%,rgba(245,163,55,.16),transparent 35%),radial-gradient(circle at 15% 85%,rgba(210,47,73,.10),transparent 40%),linear-gradient(180deg,#042641 0%,#031c30 100%)}
h1.project-title{font-family:'Montserrat',sans-serif;font-weight:850;letter-spacing:-0.03em;font-size:clamp(36px,5.5vw,56px);line-height:1.12;color:#fff;margin:12px 0 18px}
.project-lead{font-size:18px;color:var(--muted);max-width:820px;line-height:1.65;margin:0 0 32px}
.meta-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:24px}
.meta-item{padding:20px;background:var(--navy-surface);border:1px solid var(--navy-border);border-radius:18px;box-shadow:0 4px 15px rgba(0,0,0,.15)}
.meta-item small{display:block;color:var(--amber-light);font-size:11px;text-transform:uppercase;letter-spacing:.12em;font-weight:700;margin-bottom:4px}
.meta-item b{display:block;font-size:16px;color:#fff}
.cover-wrapper{margin-top:40px;border-radius:26px;overflow:hidden;border:4px solid rgba(255,255,255,.1);box-shadow:var(--shadow);position:relative;background:#031b2e}
.cover-wrapper img{width:100%;max-height:580px;object-fit:cover}
.project-content-wrap{max-width:860px;margin:0 auto;font-size:17px;line-height:1.8;color:var(--muted)}
.project-content-wrap p{margin-bottom:24px}
/* Project Detail Showcase Gallery */
.project-gallery-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:24px}
.project-gallery-item{position:relative;background:var(--navy-surface);border:1px solid var(--navy-border);border-radius:20px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.2);transition:transform .3s cubic-bezier(0.16,1,0.3,1),box-shadow .3s cubic-bezier(0.16,1,0.3,1),border-color .25s ease;cursor:pointer;display:flex;flex-direction:column}
.project-gallery-item:hover{transform:translateY(-4px);border-color:rgba(237,156,57,.5);box-shadow:0 16px 40px rgba(0,0,0,.35)}
.project-gallery-media{position:relative;width:100%;aspect-ratio:16/10;overflow:hidden;background:#021220}
.project-gallery-media img{width:100%;height:100%;object-fit:cover;transition:transform .5s cubic-bezier(0.16,1,0.3,1);display:block}
.project-gallery-item:hover .project-gallery-media img{transform:scale(1.05)}
.project-gallery-hover-overlay{position:absolute;inset:0;background:rgba(4,38,65,.45);backdrop-filter:blur(2px);opacity:0;transition:opacity .3s cubic-bezier(0.16,1,0.3,1);display:flex;align-items:center;justify-content:center;pointer-events:none}
.project-gallery-item:hover .project-gallery-hover-overlay{opacity:1}
.project-gallery-zoom-badge{background:rgba(4,38,65,.88);border:1px solid var(--amber);color:var(--amber-light);padding:8px 18px;border-radius:999px;display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;transform:translateY(8px);transition:transform .3s cubic-bezier(0.16,1,0.3,1)}
.project-gallery-item:hover .project-gallery-zoom-badge{transform:translateY(0)}
.project-gallery-info{padding:18px 22px;background:var(--navy-surface);border-top:1px solid rgba(255,255,255,.08);display:flex;flex-direction:column;gap:5px;flex:1}
.project-gallery-meta{display:flex;align-items:center;justify-content:space-between}
.project-gallery-counter{font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--amber-light)}
.project-gallery-caption{font-size:14px;font-weight:600;color:#f8fafc;line-height:1.5;margin:0}

/* Project Detail Lightbox Modal */
.project-lightbox{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:24px;opacity:0;visibility:hidden;transition:opacity .3s cubic-bezier(0.16,1,0.3,1),visibility .3s}
.project-lightbox.active{opacity:1;visibility:visible}
.project-lightbox-backdrop{position:absolute;inset:0;background:rgba(3,20,36,.94);backdrop-filter:blur(16px)}
.project-lightbox-dialog{position:relative;z-index:2;width:100%;max-width:1120px;max-height:92vh;background:#042641;border:1px solid rgba(237,156,57,.35);border-radius:24px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.6);display:flex;flex-direction:column;transform:scale(.96);transition:transform .3s cubic-bezier(0.16,1,0.3,1)}
.project-lightbox.active .project-lightbox-dialog{transform:scale(1)}
.project-lightbox-close{position:absolute;top:16px;right:18px;z-index:10;width:42px;height:42px;border-radius:50%;background:rgba(4,38,65,.85);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:24px;line-height:1;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s ease}
.project-lightbox-close:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent;transform:rotate(90deg)}
.project-lightbox-stage{position:relative;width:100%;height:60vh;min-height:360px;max-height:620px;background:#021220;display:flex;align-items:center;justify-content:center;overflow:hidden;padding:16px}
.project-lightbox-stage img{max-width:100%;max-height:100%;object-fit:contain;border-radius:8px;transition:opacity .25s ease,transform .25s cubic-bezier(0.16,1,0.3,1);user-select:none}
.project-lightbox-nav{position:absolute;top:50%;transform:translateY(-50%);z-index:5;width:48px;height:48px;border-radius:50%;background:rgba(4,38,65,.85);backdrop-filter:blur(8px);border:1px solid rgba(237,156,57,.4);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s ease}
.project-lightbox-nav:hover{background:var(--logo-gradient-h);color:#042641;border-color:transparent;transform:translateY(-50%) scale(1.08)}
.project-lightbox-prev{left:20px}
.project-lightbox-next{right:20px}
.project-lightbox-footer{padding:18px 28px;background:#042641;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:space-between;gap:20px}
.project-lightbox-caption{font-size:15px;font-weight:600;color:#f1f5f9;line-height:1.4;margin:0;flex:1}
.project-lightbox-counter{font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--amber-light);white-space:nowrap}
.project-lightbox-thumbs{display:flex;gap:10px;padding:12px 28px 20px;background:#031b2e;overflow-x:auto}
.project-lightbox-thumb{width:76px;height:52px;border-radius:8px;overflow:hidden;border:2px solid transparent;cursor:pointer;flex-shrink:0;opacity:.55;transition:all .2s ease;background:#000;padding:0}
.project-lightbox-thumb.active{border-color:var(--amber);opacity:1;transform:scale(1.05)}
.project-lightbox-thumb img{width:100%;height:100%;object-fit:cover;display:block}

.related-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:26px}
.related-card{background:var(--navy-surface);border:1px solid var(--navy-border);border-radius:20px;overflow:hidden;box-shadow:0 8px 24px rgba(0,0,0,.2);transition:transform .25s ease;display:flex;flex-direction:column}
.related-card:hover{transform:translateY(-4px);box-shadow:var(--shadow)}
.related-card img{width:100%;aspect-ratio:16/10;object-fit:cover}
.related-body{padding:20px;flex:1;display:flex;flex-direction:column}
.related-category{color:var(--amber-light);font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px}
.related-title{color:#fff;font-size:17px;font-weight:750;margin:0 0 8px}
.related-title a{color:#fff}
.related-title a:hover{color:var(--coral)}

/* Contact & Forms */
.contact-grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:35px}
.contact-card{padding:30px;border:1px solid var(--navy-border);border-radius:22px;background:var(--navy-surface)}
.contact-item{padding:16px 0;border-bottom:1px solid var(--line)}
.contact-item:last-child{border-bottom:0}
.contact-item small{display:block;color:var(--amber-light);font-size:11px;text-transform:uppercase;letter-spacing:.14em}
.contact-item b{color:#fff}
.contact-item p{color:var(--muted)}
.contact-item a{color:var(--ink)}
.contact-item a:hover{color:var(--coral)}
form{display:grid;gap:14px}
input,textarea,select{width:100%;padding:14px 16px;border:1px solid rgba(255,255,255,.15);border-radius:12px;font:inherit;background:#031b2e;color:#fff}
input:focus,textarea:focus,select:focus{border-color:var(--coral);outline:none;box-shadow:0 0 0 3px rgba(237,156,57,.2)}
textarea{min-height:130px;resize:vertical}

/* Footer */
.footer{background:var(--navy);color:var(--muted);padding:55px 0 25px}
.footer-grid{display:grid;grid-template-columns:1.2fr .8fr .8fr;gap:40px}
.footer h3{color:#fff;margin-top:0}
.footer-logo{height:96px;width:auto;max-width:240px;object-fit:contain;margin-bottom:14px;background:transparent}
.footer p{color:var(--muted)}
.footer a{color:var(--muted);transition:color .2s ease}
.footer a:hover{color:var(--amber-light)}
.copyright{border-top:1px solid rgba(255,255,255,.08);margin-top:35px;padding-top:20px;font-size:12px;color:var(--muted)}

/* Responsive */
@media(max-width:900px){
  .container{width:min(94%,720px)}
  .nav{top:12px;width:calc(100% - 24px);border-radius:18px}
  .nav.nav-scrolled{top:8px}
  .nav-inner{height:64px;min-height:64px;padding:0 16px}
  .nav-links{
    display:none;
    position:absolute;
    top:calc(100% + 10px);
    left:0;
    right:0;
    background:rgba(4,38,65,.97);
    backdrop-filter:blur(24px);
    -webkit-backdrop-filter:blur(24px);
    padding:18px 20px 22px;
    flex-direction:column;
    align-items:stretch;
    border:1px solid rgba(255,255,255,.14);
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.5);
    gap:4px;
  }
  .nav-links.open{display:flex}
  .nav-links a{color:#f3f6fa;font-size:15px;padding:10px 4px;border-bottom:1px solid rgba(255,255,255,.07)}
  .nav-links a:last-of-type{border-bottom:none}
  .menu{display:flex}
  .nav .nav-cta{display:flex !important;justify-content:center;width:100%;margin-top:10px;padding:12px 18px;text-align:center}
  .brand img{height:40px;width:auto}
  .brand span{font-size:14px}
  .hero-grid,.about-grid,.partner,.contact-grid{grid-template-columns:1fr}
  .stats{grid-template-columns:repeat(2,1fr)}
  .products{grid-template-columns:repeat(2,1fr)}
  .process{grid-template-columns:1fr 1fr}
  .team-grid{grid-template-columns:repeat(2,1fr)}
  .portfolio-grid{grid-template-columns:repeat(2,1fr);gap:20px}
  .meta-grid{grid-template-columns:repeat(2,1fr)}
  .related-grid{grid-template-columns:repeat(2,1fr)}
  .gallery-grid, .project-gallery-grid{grid-template-columns:1fr}
  .project-lightbox-stage{height:46vh;min-height:280px}
  .project-lightbox-footer{padding:14px 20px}
  .project-lightbox-thumbs{padding:10px 20px 16px}
  .project-lightbox-thumb{width:62px;height:42px}
  .project-lightbox-nav{width:40px;height:40px}
  .gallery-main img{height:380px}
  .footer-grid{grid-template-columns:1fr;gap:22px}
}

@media(max-width:560px){
  .container{width:92%}
  .nav{top:10px;width:calc(100% - 16px);border-radius:16px}
  .nav.nav-scrolled{top:6px}
  .nav-inner{height:60px;min-height:60px;padding:0 14px}
  .nav-links{top:calc(100% + 8px);border-radius:16px;padding:16px 18px}
  .brand{gap:10px;min-width:0}
  .brand img{height:36px;width:auto}
  .brand span{font-size:12px;line-height:1.15;max-width:145px}
  .hero{padding-top:125px;padding-bottom:75px}
  .hero::after{height:32px}
  .hero-secondary-logo{max-width:340px;max-height:115px}
  .hero .stat{padding:16px 18px;min-height:auto}
  .section{padding:58px 0}
  .section.alt{padding:75px 0}
  .section.alt::before,.section.alt::after{height:32px}
  .page-hero{padding:130px 0 45px}
  .project-hero{padding:120px 0 35px}
  .stats,.products,.process,.team-grid,.portfolio-grid,.meta-grid,.related-grid,.gallery-grid,.project-gallery-grid{grid-template-columns:1fr}
  .project-lightbox{padding:10px}
  .project-lightbox-dialog{border-radius:18px;max-height:94vh}
  .project-lightbox-stage{height:38vh;min-height:230px}
  .project-lightbox-nav{display:none}
  .project-lightbox-footer{flex-direction:column;align-items:flex-start;gap:6px}
  .section-head h2,.quote h2{font-size:32px}
  .cta-banner h2{font-size:28px}
  .hero-actions .btn{width:100%}
  .cover-wrapper{border-width:4px}
  .cta-banner{padding:30px 18px}
}

@media(max-width:380px){
  .brand img{height:32px;width:auto}
  .brand span{display:none}
  .hero-secondary-logo{max-width:270px;max-height:90px}
  .products{grid-template-columns:1fr}
  .product{min-height:130px}
  .stats{grid-template-columns:1fr}
  h1{font-size:42px}
}

/* Image safety */
html,body{overflow-x:hidden}
img{height:auto;object-fit:cover;-webkit-user-drag:none}
button,a,input,textarea,select{-webkit-tap-highlight-color:transparent}
</style>
@stack('styles')
</head>
<body>

<header class="nav">
  <div class="container nav-inner">
    <a class="brand" href="{{ route('home') }}#home">
      <img src="{{ $resolveImage($settings->logo, 'images/logo.png') }}?v=2" alt="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
      <span>{{ $settings->company_name ?? 'Adorn Trading PLC' }}</span>
    </a>
    <button class="menu" aria-label="Open menu" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
    <nav class="nav-links">
      <a href="{{ route('home') }}#about">About</a>
      <a href="{{ route('home') }}#products">Products</a>
      <a href="{{ route('home') }}#solutions">Solutions</a>
      <a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'active' : '' }}">Portfolio</a>
      <a href="{{ route('home') }}#process">How We Work</a>
      <a href="{{ route('team.index') }}" class="{{ request()->routeIs('team.*') ? 'active' : '' }}">Team</a>
      <a href="{{ route('home') }}#showroom">Showroom</a>
      <a href="{{ route('home') }}#gallery">Gallery</a>
      <a href="{{ route('home') }}#contact" class="btn btn-gold nav-cta">Request a Quote</a>
    </nav>
  </div>
</header>

<main>
  @yield('content')
</main>

<footer class="footer">
  <div class="container footer-grid">
    <div>
      <img class="footer-logo" src="{{ $resolveImage($settings->logo, 'images/logo.png') }}?v=2" alt="{{ $settings->company_name ?? 'Adorn Trading PLC' }}">
      <p>{{ $settings->tagline ?? 'Design. Source. Deliver.' }}</p>
      <p>{{ $settings->footer_about ?? 'Premium interior finishing, procurement and project support for Ethiopia.' }}</p>
    </div>
    <div>
      <h3>Explore</h3>
      <p><a href="{{ route('home') }}#about">About</a></p>
      <p><a href="{{ route('home') }}#products">Products</a></p>
      <p><a href="{{ route('home') }}#solutions">Solutions</a></p>
      <p><a href="{{ route('portfolio.index') }}">Portfolio</a></p>
      <p><a href="{{ route('home') }}#process">How We Work</a></p>
      <p><a href="{{ route('team.index') }}">Team</a></p>
    </div>
    <div>
      <h3>Contact</h3>
      <p>{{ $settings->contact_address ?? 'Addis Ababa, Ethiopia' }}</p>
      <p>{{ $settings->contact_phone ?? '+251 9… / +251 7…' }}</p>
      <p><a href="mailto:{{ $settings->contact_email ?? 'info@adorntrading.com' }}">{{ $settings->contact_email ?? 'info@adorntrading.com' }}</a></p>
    </div>
  </div>
  <div class="container copyright">{{ $settings->footer_copyright ?? '© 2026 Adorn Trading PLC. All rights reserved.' }}</div>
</footer>

<script>
(function(){
  const nav = document.querySelector('.nav');
  if (nav) {
    const onScroll = () => {
      if (window.scrollY > 20) {
        nav.classList.add('nav-scrolled');
      } else {
        nav.classList.remove('nav-scrolled');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }
  document.querySelectorAll('.nav-links a').forEach(a => {
    a.addEventListener('click', () => {
      const links = document.querySelector('.nav-links');
      if (links) links.classList.remove('open');
    });
  });
})();
</script>
@stack('scripts')
</body>
</html>
