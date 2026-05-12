@extends('visitor.layouts.app')

@section('title', 'Technologies')
@section('seo_title', 'Technology Stack | Perfetto Solutions Rajkot')
@section('meta_description', 'Explore Perfetto Solutions technology stack, architecture practices, quality standards, and deployment process for scalable software development.')
@section('meta_keywords', 'technology stack, Laravel, Node.js, MySQL, MongoDB, Bootstrap, JavaScript, cloud tools, software architecture')
@section('canonical_url', route('technology'))
@section('og_type', 'website')

@section('content')
  <!-- Page Header -->
  <section class="hero-section py-5">
    <div class="container text-center">
      <h1 class="hero-title reveal-up">Technologies &amp; Engineering Excellence</h1>
      <p class="hero-subtitle mx-auto reveal-up delay-1">
        At Perfetto Solutions, we select technologies based on performance, security, and
        long-term maintainability so your software stays future-ready.
      </p>
    </div>
  </section>

  <!-- Core Technology Stack -->
  <section class="section-padding">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-8">
          <h2 class="section-title">Our Core Technology Stack</h2>
          <p class="section-subtitle">
            We use trusted frameworks and tools to build scalable web applications, mobile platforms,
            and business automation systems.
          </p>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-display"></i></span>
            <h5 class="fw-bold">Frontend</h5>
            <p class="text-muted-custom mb-2">Modern, responsive, and user-friendly interfaces.</p>
            <ul class="mb-0 text-muted-custom">
              <li>HTML5</li>
              <li>CSS3</li>
              <li>Bootstrap 5</li>
              <li>JavaScript</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-server"></i></span>
            <h5 class="fw-bold">Backend</h5>
            <p class="text-muted-custom mb-2">Secure APIs and scalable business logic layers.</p>
            <ul class="mb-0 text-muted-custom">
              <li>PHP</li>
              <li>Laravel</li>
              <li>Node.js</li>
              <li>REST API Design</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-database"></i></span>
            <h5 class="fw-bold">Database</h5>
            <p class="text-muted-custom mb-2">High-performance storage for growing applications.</p>
            <ul class="mb-0 text-muted-custom">
              <li>MySQL</li>
              <li>MongoDB</li>
              <li>Optimized Queries</li>
              <li>Data Security</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-cloud"></i></span>
            <h5 class="fw-bold">DevOps &amp; Tools</h5>
            <p class="text-muted-custom mb-2">Reliable deployment and collaboration workflows.</p>
            <ul class="mb-0 text-muted-custom">
              <li>Git Version Control</li>
              <li>Third-party APIs</li>
              <li>Cloud Hosting</li>
              <li>CI/CD Ready Setup</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Architecture & Quality -->
  <section class="section-padding light-section">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-layer-group"></i></span>
            <h5 class="fw-bold">Scalable Architecture</h5>
            <p class="mb-0 text-muted-custom">
              Modular code structure, reusable components, and clean service layers help your
              application handle future growth without major rewrites.
            </p>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-shield-halved"></i></span>
            <h5 class="fw-bold">Security by Design</h5>
            <p class="mb-0 text-muted-custom">
              We follow secure coding standards, role-based access control, validation, and
              vulnerability-aware development across the project lifecycle.
            </p>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="info-card h-100">
            <span class="icon-badge"><i class="fa-solid fa-gauge-high"></i></span>
            <h5 class="fw-bold">Performance Focused</h5>
            <p class="mb-0 text-muted-custom">
              We optimize database queries, assets, and architecture decisions to deliver fast and
              stable user experiences for web and mobile users.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Delivery Workflow -->
  <section class="section-padding">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-8">
          <h2 class="section-title">How We Apply Technology</h2>
          <p class="section-subtitle">
            Our engineering workflow ensures every technology decision is aligned with business goals.
          </p>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">01. Requirement Mapping</h6>
            <p class="mb-0 text-muted-custom">Understand business workflows, users, and core problems.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">02. Stack Selection</h6>
            <p class="mb-0 text-muted-custom">Choose frameworks based on speed, scalability, and budget.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">03. Build &amp; Integrate</h6>
            <p class="mb-0 text-muted-custom">Develop modules, integrate APIs, and maintain coding standards.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="info-card h-100">
            <h6 class="fw-bold text-primary">04. Test &amp; Optimize</h6>
            <p class="mb-0 text-muted-custom">Run QA, performance checks, and production-readiness validation.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
