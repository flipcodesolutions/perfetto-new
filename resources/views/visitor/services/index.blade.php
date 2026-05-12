@extends('visitor.layouts.app')

@section('title', 'Services')
@section('seo_title', 'IT Services in Rajkot | Perfetto Solutions')
@section('meta_description', 'Explore our IT services: website development, e-commerce development, CRM systems, mobile apps, UI/UX design, and maintenance support.')
@section('meta_keywords', 'IT services, website development, e-commerce development, CRM development, mobile app development, UI UX design')
@section('canonical_url', route('services'))
@section('og_type', 'website')
@section('og_image', asset('images/logo.png'))
@section('og_image_alt', 'Perfetto Solutions services')

@push('structured_data')
  <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "WebPage",
          "name": "IT Services in Rajkot | Perfetto Solutions",
          "url": "{{ route('services') }}",
          "description": "Explore our IT services: website development, e-commerce development, CRM systems, mobile apps, UI/UX design, and maintenance support.",
          "isPartOf": {
            "@@type": "WebSite",
            "name": "Perfetto Solutions",
            "url": "{{ url('/') }}"
          },
          "inLanguage": "en-IN"
        },
        {
          "@@type": "BreadcrumbList",
          "itemListElement": [
            {
              "@@type": "ListItem",
              "position": 1,
              "name": "Home",
              "item": "{{ route('home') }}"
            },
            {
              "@@type": "ListItem",
              "position": 2,
              "name": "Services",
              "item": "{{ route('services') }}"
            }
          ]
        }
      ]
    }
  </script>
@endpush

@section('content')
  <!-- Page Header -->
  <section class="hero-section py-5">
    <div class="container text-center">
      <h1 class="hero-title reveal-up">Our Services</h1>
      <p class="hero-subtitle mx-auto reveal-up delay-1">
        Comprehensive IT services designed to accelerate your business growth and digital
        transformation.
      </p>
    </div>
  </section>

  <!-- Services Grid -->
  <section class="section-padding">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-8">
          <h2 class="section-title">Services Built for Real Business Outcomes</h2>
          <p class="section-subtitle">
            We focus on practical, growth-ready solutions that improve customer experience,
            streamline operations, and increase digital performance.
          </p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-laptop-code"></i></span>
            <h5 class="fw-bold">Website Development</h5>
            <p class="mb-2 text-muted-custom">
              Custom business websites that are responsive, fast, and optimized for growth.
            </p>
            <ul class="mb-0 ps-3 text-muted-custom small">
              <li>Corporate and portfolio websites</li>
              <li>SEO-ready structure and speed optimization</li>
              <li>Lead-focused pages and conversion forms</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-store"></i></span>
            <h5 class="fw-bold">E-commerce Development</h5>
            <p class="mb-2 text-muted-custom">
              Secure online stores with payment gateway integration and modern shopping flows.
            </p>
            <ul class="mb-0 ps-3 text-muted-custom small">
              <li>Product catalog and inventory setup</li>
              <li>Payment, shipping, and order management</li>
              <li>Checkout optimization for better conversions</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-people-group"></i></span>
            <h5 class="fw-bold">CRM Development</h5>
            <p class="mb-2 text-muted-custom">
              Powerful CRM systems that improve customer management and business operations.
            </p>
            <ul class="mb-0 ps-3 text-muted-custom small">
              <li>Lead pipeline and customer lifecycle tracking</li>
              <li>Automation for tasks, reminders, and follow-ups</li>
              <li>Custom dashboards and performance reports</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-mobile-screen"></i></span>
            <h5 class="fw-bold">Mobile App Development</h5>
            <p class="mb-2 text-muted-custom">
              High-performance Android and iOS apps built for excellent user experiences.
            </p>
            <ul class="mb-0 ps-3 text-muted-custom small">
              <li>Cross-platform and native app solutions</li>
              <li>API integrations and real-time data sync</li>
              <li>App publishing support for Play/App Store</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-pen-ruler"></i></span>
            <h5 class="fw-bold">UI/UX Design</h5>
            <p class="mb-2 text-muted-custom">
              Intuitive interfaces and conversion-friendly user journeys crafted with precision.
            </p>
            <ul class="mb-0 ps-3 text-muted-custom small">
              <li>Wireframes, clickable prototypes, and design systems</li>
              <li>User flow and usability-focused layouts</li>
              <li>Consistent branding across product screens</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-screwdriver-wrench"></i></span>
            <h5 class="fw-bold">Maintenance &amp; Support</h5>
            <p class="mb-2 text-muted-custom">
              Ongoing updates, monitoring, and support to keep your systems secure and stable.
            </p>
            <ul class="mb-0 ps-3 text-muted-custom small">
              <li>Regular updates, backups, and bug fixes</li>
              <li>Security patching and uptime monitoring</li>
              <li>Performance tuning and technical assistance</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Our Delivery Approach -->
  <section class="section-padding light-section">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-8">
          <h2 class="section-title">Our Service Delivery Approach</h2>
          <p class="section-subtitle">
            Each project follows a clear process to reduce risk, improve quality, and keep delivery on time.
          </p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">01. Discovery</h6>
            <p class="mb-0 text-muted-custom">
              We understand your goals, users, and business priorities before writing code.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">02. Planning</h6>
            <p class="mb-0 text-muted-custom">
              We prepare scope, milestones, timelines, and technology recommendations.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">03. Build &amp; QA</h6>
            <p class="mb-0 text-muted-custom">
              Our team develops features, integrates systems, and performs complete testing.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">04. Launch &amp; Support</h6>
            <p class="mb-0 text-muted-custom">
              We deploy confidently and continue with maintenance, optimization, and support.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Engagement Models -->
  <section class="section-padding">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="info-card h-100">
            <h4 class="fw-bold mb-3">Engagement Models</h4>
            <p class="text-muted-custom">
              Choose a collaboration model that best fits your team structure and project complexity.
            </p>
            <ul class="mb-0 text-muted-custom">
              <li class="mb-2"><strong>Fixed Scope Projects:</strong> best for clearly defined requirements.</li>
              <li class="mb-2"><strong>Dedicated Team:</strong> ideal for long-term development and scaling.</li>
              <li><strong>Hourly Support:</strong> flexible assistance for upgrades and maintenance.</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="info-card h-100">
            <h4 class="fw-bold mb-3">What You Can Expect</h4>
            <ul class="mb-0 text-muted-custom">
              <li class="mb-2">Transparent progress updates and milestone tracking.</li>
              <li class="mb-2">Clean, maintainable code aligned with best practices.</li>
              <li class="mb-2">Business-focused recommendations, not just technical delivery.</li>
              <li>Reliable post-launch support for continuous improvement.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
