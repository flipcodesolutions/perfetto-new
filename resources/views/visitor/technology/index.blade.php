@extends('visitor.layouts.app')

@section('title', 'Technologies')
@section('seo_title', 'Technology Stack | Perfetto Solutions Rajkot')
@section('meta_description', 'Explore Perfetto Solutions technology stack including React JS, React Native, Flutter,
    Node, Laravel, WordPress, Figma, Squarespace, and Shopify.')
@section('meta_keywords', 'React JS, React Native, Flutter, Node.js, Laravel, WordPress, Figma, Squarespace, Shopify')
@section('canonical_url', route('technology'))
@section('og_type', 'website')
@section('og_image', asset('images/logo.png'))
@section('og_image_alt', 'Perfetto Solutions technology stack')

@push('structured_data')
    <script type="application/ld+json">
      {
        "@@context": "https://schema.org",
        "@@graph": [
          {
            "@@type": "WebPage",
            "name": "Technology Stack | Perfetto Solutions Rajkot",
            "url": "{{ route('technology') }}",
            "description": "Explore Perfetto Solutions technology stack including React JS, React Native, Flutter, Node, Laravel, WordPress, Figma, Squarespace, and Shopify.",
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
                "name": "Technologies",
                "item": "{{ route('technology') }}"
              }
            ]
          },
          {
            "@@type": "ItemList",
            "name": "Technologies and platforms used by Perfetto Solutions",
            "description": "Core web, mobile, CMS, commerce, and design tools we use to deliver client projects.",
            "numberOfItems": 11,
            "itemListElement": [
              { "@@type": "ListItem", "position": 1, "item": { "@@type": "Thing", "name": "React JS" } },
              { "@@type": "ListItem", "position": 2, "item": { "@@type": "Thing", "name": "Node.js" } },
              { "@@type": "ListItem", "position": 3, "item": { "@@type": "Thing", "name": "Laravel" } },
              { "@@type": "ListItem", "position": 4, "item": { "@@type": "Thing", "name": "React Native" } },
              { "@@type": "ListItem", "position": 5, "item": { "@@type": "Thing", "name": "Flutter" } },
              { "@@type": "ListItem", "position": 6, "item": { "@@type": "Thing", "name": "WordPress" } },
              { "@@type": "ListItem", "position": 7, "item": { "@@type": "Thing", "name": "Shopify" } },
              { "@@type": "ListItem", "position": 8, "item": { "@@type": "Thing", "name": "Squarespace" } },
              { "@@type": "ListItem", "position": 9, "item": { "@@type": "Thing", "name": "Figma" } },
              { "@@type": "ListItem", "position": 10, "item": { "@@type": "Thing", "name": "Component design systems" } },
              { "@@type": "ListItem", "position": 11, "item": { "@@type": "Thing", "name": "Interactive prototypes" } }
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
            <h1 class="hero-title reveal-up">Technologies &amp; Engineering Excellence</h1>
            <p class="hero-subtitle mx-auto reveal-up delay-1">
                We work with modern web, mobile, design, and CMS platforms to build scalable
                digital products for startups, brands, and growing businesses.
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
                        These are the main technologies and platforms we actively use across our development and design
                        services.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-display"></i></span>
                        <h5 class="fw-bold">Web Development</h5>
                        <p class="text-muted-custom mb-2">Modern interfaces and scalable web applications.</p>
                        <ul class="mb-0 text-muted-custom">
                            <li>React JS</li>
                            <li>Node.js</li>
                            <li>Laravel</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-server"></i></span>
                        <h5 class="fw-bold">Mobile Apps</h5>
                        <p class="text-muted-custom mb-2">Cross-platform development for Android and iOS.</p>
                        <ul class="mb-0 text-muted-custom">
                            <li>React Native</li>
                            <li>Flutter</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-database"></i></span>
                        <h5 class="fw-bold">CMS &amp; Commerce</h5>
                        <p class="text-muted-custom mb-2">Content and store platforms for business growth.</p>
                        <ul class="mb-0 text-muted-custom">
                            <li>WordPress</li>
                            <li>Shopify</li>
                            <li>Squarespace</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-cloud"></i></span>
                        <h5 class="fw-bold">Design &amp; Prototyping</h5>
                        <p class="text-muted-custom mb-2">UI/UX wireframing and collaborative design systems.</p>
                        <ul class="mb-0 text-muted-custom">
                            <li>Figma</li>
                            <li>Component Design</li>
                            <li>Interactive Prototypes</li>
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
                            We build maintainable architecture with React, Node, and Laravel to support
                            long-term product growth and clean code upgrades.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-shield-halved"></i></span>
                        <h5 class="fw-bold">Security by Design</h5>
                        <p class="mb-0 text-muted-custom">
                            From backend APIs to CMS websites, we follow secure coding, access control,
                            and best-practice deployment standards.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-gauge-high"></i></span>
                        <h5 class="fw-bold">Performance Focused</h5>
                        <p class="mb-0 text-muted-custom">
                            We optimize UI assets, API responses, and mobile performance to deliver smooth
                            user experiences across platforms.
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
                        Our workflow helps us select the right platform stack for each project requirement.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <h6 class="fw-bold text-primary">01. Requirement Mapping</h6>
                        <p class="mb-0 text-muted-custom">Understand business goals, users, and preferred platforms.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <h6 class="fw-bold text-primary">02. Stack Selection</h6>
                        <p class="mb-0 text-muted-custom">Choose React, Flutter, Laravel, Shopify, or WordPress based on
                            project fit.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <h6 class="fw-bold text-primary">03. Build &amp; Integrate</h6>
                        <p class="mb-0 text-muted-custom">Build features, design in Figma, and integrate APIs/CMS modules.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <h6 class="fw-bold text-primary">04. Test &amp; Optimize</h6>
                        <p class="mb-0 text-muted-custom">Test quality, optimize performance, and launch production-ready
                            solutions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
