@extends('visitor.layouts.app')

@section('title', 'About')
@section('seo_title', 'About Perfetto Solutions | IT Experts in Rajkot')
@section('meta_description', 'Learn about Perfetto Solutions, our mission, vision, expert team, and values that drive successful digital products for businesses.')
@section('meta_keywords', 'about IT company, software company profile, mission and vision, digital transformation experts')
@section('canonical_url', route('about'))
@section('og_type', 'article')

@section('content')
  <!-- Page Header -->
  <section class="hero-section py-5">
    <div class="container text-center">
      <h1 class="hero-title reveal-up">About Us</h1>
      <p class="hero-subtitle mx-auto reveal-up delay-1">
        We are a passionate team of developers, designers, and strategists creating digital
        solutions that help businesses thrive.
      </p>
    </div>
  </section>

  <!-- Company Overview -->
  <section class="section-padding">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <h2 class="section-title">Company Overview</h2>
          <p class="text-muted-custom mb-3">
            Perfetto Solutions delivers enterprise-grade software with a startup mindset.
            We combine innovation, technical depth, and strategic planning to build web,
            mobile, and cloud products that solve real business challenges.
          </p>
          <p class="text-muted-custom mb-0">
            Over the years, we have supported businesses across retail, healthcare, finance,
            logistics, and education by modernizing legacy systems and launching digital
            platforms that improve operations and customer experience.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="info-card">
            <h5 class="fw-bold text-primary">Our Focus</h5>
            <p class="mb-3 text-muted-custom">
              Helping organizations modernize processes, improve customer engagement, and scale
              efficiently through dependable technology services.
            </p>
            <ul class="list-unstyled mb-0 text-muted-custom">
              <li class="mb-2">
                <i class="fa-solid fa-check text-primary me-2"></i>Business-driven digital
                strategy
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-check text-primary me-2"></i>Secure and scalable
                architecture
              </li>
              <li>
                <i class="fa-solid fa-check text-primary me-2"></i>Continuous optimization and
                support
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="section-padding light-section">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-bullseye"></i></span>
            <h5 class="fw-bold">Mission</h5>
            <p class="mb-0 text-muted-custom">
              To empower businesses with intelligent, scalable, and secure IT solutions that
              create measurable impact.
            </p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-eye"></i></span>
            <h5 class="fw-bold">Vision</h5>
            <p class="mb-0 text-muted-custom">
              To become a globally trusted technology partner known for innovation, quality,
              and customer success.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Company Journey -->
  <section class="section-padding">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-9">
          <h2 class="section-title">Our Journey</h2>
          <p class="section-subtitle">
            We have steadily grown by solving complex technology challenges and building
            long-term partnerships.
          </p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h5 class="fw-bold text-primary">2018</h5>
            <p class="mb-0 text-muted-custom">
              Founded with a mission to provide reliable and affordable web solutions.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h5 class="fw-bold text-primary">2020</h5>
            <p class="mb-0 text-muted-custom">
              Expanded to mobile app and CRM development for global clients.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h5 class="fw-bold text-primary">2023</h5>
            <p class="mb-0 text-muted-custom">
              Delivered 100+ projects across multiple industries and business sizes.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h5 class="fw-bold text-primary">Today</h5>
            <p class="mb-0 text-muted-custom">
              Focused on cloud-first, AI-ready, and data-driven digital transformation.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Team -->
  <section class="section-padding">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-8">
          <h2 class="section-title">Our Team</h2>
          <p class="section-subtitle">
            A multidisciplinary team committed to turning ideas into high-value digital
            products.
          </p>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="info-card text-center">
            <span class="icon-badge"><i class="fa-solid fa-user-tie"></i></span>
            <h5 class="fw-bold">Project Leadership</h5>
            <p class="mb-0 text-muted-custom">
              Strategic thinkers ensuring smooth delivery and measurable outcomes.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="info-card text-center">
            <span class="icon-badge"><i class="fa-solid fa-code-branch"></i></span>
            <h5 class="fw-bold">Engineering Team</h5>
            <p class="mb-0 text-muted-custom">
              Skilled developers building secure, maintainable, and high-performing systems.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="info-card text-center">
            <span class="icon-badge"><i class="fa-solid fa-palette"></i></span>
            <h5 class="fw-bold">Design Team</h5>
            <p class="mb-0 text-muted-custom">
              Creative UX specialists crafting intuitive and engaging interfaces.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Values -->
  <section class="section-padding light-section">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-8">
          <h2 class="section-title">Core Values</h2>
        </div>
      </div>
      <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
          <div class="info-card text-center">
            <span class="icon-badge"><i class="fa-solid fa-scale-balanced"></i></span>
            <h6 class="fw-bold">Integrity</h6>
            <p class="mb-0 text-muted-custom">
              Transparent communication and ethical decision-making in every project.
            </p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="info-card text-center">
            <span class="icon-badge"><i class="fa-solid fa-rocket"></i></span>
            <h6 class="fw-bold">Innovation</h6>
            <p class="mb-0 text-muted-custom">
              Embracing modern tools and ideas to build future-ready digital products.
            </p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="info-card text-center">
            <span class="icon-badge"><i class="fa-solid fa-award"></i></span>
            <h6 class="fw-bold">Quality</h6>
            <p class="mb-0 text-muted-custom">
              Maintaining high engineering standards, testing rigor, and performance focus.
            </p>
          </div>
        </div>
        <div class="col-sm-6 col-lg-3">
          <div class="info-card text-center">
            <span class="icon-badge"><i class="fa-solid fa-handshake-angle"></i></span>
            <h6 class="fw-bold">Customer Satisfaction</h6>
            <p class="mb-0 text-muted-custom">
              Building long-term partnerships by delivering value, reliability, and trust.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
