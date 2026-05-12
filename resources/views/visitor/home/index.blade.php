@extends('visitor.layouts.app')

@section('title', 'Home')
@section('seo_title', 'Perfetto Solutions | IT Company in Rajkot')
@section('meta_description',
    'Perfetto Solutions helps businesses with web development, app development, CRM solutions,
    and scalable digital transformation services.')
@section('meta_keywords',
    'IT company Rajkot, web development company Gujarat, software company Surendranagar, IT solutions,
    app development company, CRM development, e-commerce solutions')
@section('canonical_url', route('home'))
@section('og_type', 'website')
@section('og_image', asset('images/logo.png'))
@section('og_image_alt', 'Perfetto Solutions company logo')

@push('structured_data')
    <script type="application/ld+json">
      {
        "@@context": "https://schema.org",
        "@@type": "WebPage",
        "name": "Perfetto Solutions | IT Company in Surendranagar & Rajkot",
        "url": "{{ route('home') }}",
        "description": "Perfetto Solutions helps businesses with web development, app development, CRM solutions, and scalable digital transformation services.",
        "isPartOf": {
          "@@type": "WebSite",
          "name": "Perfetto Solutions",
          "url": "{{ url('/') }}"
        },
        "inLanguage": "en-IN"
      }
    </script>
@endpush

@section('content')
    <!-- Home Hero -->
    <section class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="hero-title reveal-up">
                        Empowering Businesses with Smart IT Solutions
                    </h1>
                    <p class="hero-subtitle mt-3 reveal-up delay-1">
                        We help startups and enterprises build scalable digital products with modern
                        technology, proven strategies, and user-focused design.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mt-4 reveal-up delay-2">
                        <a class="btn btn-light btn-lg px-4" href="{{ route('services') }}">Get Started</a>
                        <a class="btn btn-outline-light btn-lg px-4" href="{{ route('contact') }}">Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="info-card bg-white reveal-up delay-3">
                        <h5 class="fw-bold mb-3 text-primary">Trusted IT Partner</h5>
                        <p class="mb-0 text-muted-custom">
                            From idea validation to long-term maintenance, we deliver end-to-end IT
                            solutions that improve efficiency, drive growth, and keep your business ahead.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Short -->
    <section class="section-padding light-section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title reveal-up">About Perfetto Solutions</h2>
                    <p class="section-subtitle reveal-up delay-1">
                        Perfetto Solutions is a software development company founded in the year 2010 in Surendranagar,
                        Gujarat. The founder of the company is the Late Mr. Hemal Shukla. He and his allies successfully
                        ventured into Web Development, Software Application Designing, and Programming. Perfetto Solutions
                        has progressed exceptionally and has accomplished more than 100 designing and developing projects on
                        time.</p>
                    <ul class="list-unstyled mt-3 mb-0 text-muted-custom">
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-primary me-2"></i>End-to-end software
                            product development</li>
                        <li class="mb-2"><i class="fa-solid fa-circle-check text-primary me-2"></i>Agile delivery with
                            transparent communication</li>
                        <li><i class="fa-solid fa-circle-check text-primary me-2"></i>Long-term support for growth and
                            maintenance</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-card text-center">
                                <h3 class="fw-bold text-primary mb-1">120+</h3>
                                <p class="mb-0 text-muted-custom">Projects Delivered</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card text-center">
                                <h3 class="fw-bold text-primary mb-1">95%</h3>
                                <p class="mb-0 text-muted-custom">Client Retention</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card text-center">
                                <h3 class="fw-bold text-primary mb-1">40+</h3>
                                <p class="mb-0 text-muted-custom">IT Specialists</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-card text-center">
                                <h3 class="fw-bold text-primary mb-1">
                                    <?php echo date('Y') - 2010; ?>+</h3>
                                <p class="mb-0 text-muted-custom">Years Experience</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Highlights -->
    <section class="section-padding">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h2 class="section-title">Our Service Highlights</h2>
                    <p class="section-subtitle">
                        We build reliable software products that solve real-world business problems.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-code"></i></span>
                        <h5 class="fw-bold">Web Development</h5>
                        <p class="mb-0 text-muted-custom">
                            Fast, secure, and SEO-friendly websites tailored to your business goals.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-mobile-screen-button"></i></span>
                        <h5 class="fw-bold">App Development</h5>
                        <p class="mb-0 text-muted-custom">
                            Native and cross-platform applications for engaging mobile experiences.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-cart-shopping"></i></span>
                        <h5 class="fw-bold">E-commerce</h5>
                        <p class="mb-0 text-muted-custom">
                            Conversion-focused online stores with seamless checkout and integrations.
                        </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-people-arrows"></i></span>
                        <h5 class="fw-bold">CRM Solutions</h5>
                        <p class="mb-0 text-muted-custom">
                            Custom CRM systems that streamline customer relationships and workflows.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section-padding light-section">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8">
                    <h2 class="section-title">Why Choose Us</h2>
                    <p class="section-subtitle">
                        We combine technical excellence, transparent communication, and business-first
                        thinking.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="info-card">
                        <span class="icon-badge"><i class="fa-solid fa-shield-halved"></i></span>
                        <h5 class="fw-bold">Reliable Delivery</h5>
                        <p class="mb-0 text-muted-custom">
                            Predictable timelines and high-quality engineering standards.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card">
                        <span class="icon-badge"><i class="fa-solid fa-lightbulb"></i></span>
                        <h5 class="fw-bold">Innovative Thinking</h5>
                        <p class="mb-0 text-muted-custom">
                            Modern tools and creative solutions for complex challenges.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card">
                        <span class="icon-badge"><i class="fa-solid fa-headset"></i></span>
                        <h5 class="fw-bold">Dedicated Support</h5>
                        <p class="mb-0 text-muted-custom">
                            Responsive team support and continuous optimization after launch.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Delivery Process -->
    <section class="section-padding">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8">
                    <h2 class="section-title">Our Delivery Process</h2>
                    <p class="section-subtitle">
                        A proven process that keeps projects aligned with business goals from concept to
                        launch.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-magnifying-glass-chart"></i></span>
                        <h5 class="fw-bold">01. Discovery</h5>
                        <p class="mb-0 text-muted-custom">
                            We gather requirements, define scope, and map technical direction.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-sitemap"></i></span>
                        <h5 class="fw-bold">02. Planning</h5>
                        <p class="mb-0 text-muted-custom">
                            Our team creates a sprint roadmap, architecture plan, and project milestones.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-gears"></i></span>
                        <h5 class="fw-bold">03. Development</h5>
                        <p class="mb-0 text-muted-custom">
                            We design, build, test, and optimize your solution with iterative feedback.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="info-card h-100">
                        <span class="icon-badge"><i class="fa-solid fa-rocket"></i></span>
                        <h5 class="fw-bold">04. Launch &amp; Support</h5>
                        <p class="mb-0 text-muted-custom">
                            We deploy with confidence and provide ongoing improvements and support.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="section-padding">
        <div class="container">
            <div class="cta-box text-center">
                <h2 class="fw-bold">Ready to build your next digital product?</h2>
                <p class="mb-4">
                    Partner with Perfetto Solutions and turn your ideas into scalable, high-performing software.
                </p>
                <a class="btn btn-light btn-lg px-4" href="{{ route('contact') }}">Book a Free Consultation</a>
            </div>
        </div>
    </section>
@endsection
