<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('seo_title', 'Perfetto Solutions | IT Company in Rajkot')</title>
    <meta name="description" content="@yield('meta_description', 'Perfetto Solutions provides modern web development, mobile app development, CRM, e-commerce, and digital transformation services for growing businesses.')" />
    <meta name="keywords" content="@yield('meta_keywords', 'IT company, web development, mobile app development, CRM development, e-commerce development, Laravel development, software company')" />
    <meta name="robots" content="@yield('meta_robots', 'index, follow')" />
    <link rel="canonical" href="@yield('canonical_url', url()->current())" />

    <!-- Open Graph (for social sharing) -->
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:title" content="@yield('seo_title', 'Perfetto Solutions | IT Company in Rajkot')" />
    <meta property="og:description" content="@yield('meta_description', 'Perfetto Solutions provides modern web development, mobile app development, CRM, e-commerce, and digital transformation services for growing businesses.')" />
    <meta property="og:url" content="@yield('canonical_url', url()->current())" />
    <meta property="og:image" content="{{ asset('images/logo.png') }}" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('seo_title', 'Perfetto Solutions | IT Company in Rajkot')" />
    <meta name="twitter:description" content="@yield('meta_description', 'Perfetto Solutions provides modern web development, mobile app development, CRM, e-commerce, and digital transformation services for growing businesses.')" />
    <meta name="twitter:image" content="{{ asset('images/logo.png') }}" />

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Local CSS from public folder -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

    <!-- Structured data to help search engines understand the business -->
    <script type="application/ld+json">
      {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "Perfetto Solutions",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/logo.png') }}",
        "contactPoint": {
          "@@type": "ContactPoint",
          "telephone": "+1-555-123-4567",
          "contactType": "customer service",
          "areaServed": "Worldwide"
        },
        "sameAs": [
          "https://facebook.com/",
          "https://linkedin.com/",
          "https://twitter.com/",
          "https://instagram.com/"
        ]
      }
    </script>
</head>

<body>
    <!-- Common Navbar (used on all pages) -->
    <nav class="navbar navbar-expand-lg sticky-top main-navbar py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Perfetto Solutions Logo" class="brand-logo" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}"
                            href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('technology') ? 'active' : '' }}"
                            href="{{ route('technology') }}">Technologies</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary px-3" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dynamic page section -->
    <main>
        @yield('content')
    </main>

    <!-- Common Footer (used on all pages) -->
    <footer class="main-footer py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="footer-title">Perfetto Solutions</h5>
                    <p class="footer-text mb-3">
                        We build secure and scalable software products that help businesses modernize operations and
                        accelerate growth.
                    </p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook" class="text-decoration-none"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="LinkedIn" class="text-decoration-none"><i
                                class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Twitter" class="text-decoration-none"><i
                                class="fab fa-x-twitter"></i></a>
                        <a href="#" aria-label="Instagram" class="text-decoration-none"><i
                                class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-2">
                    <h6 class="footer-title">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('technology') }}">Technologies</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <h6 class="footer-title">Our Services</h6>
                    <ul class="footer-links">
                        <li><a href="{{ route('services') }}">Website Development</a></li>
                        <li><a href="{{ route('services') }}">Mobile App Development</a></li>
                        <li><a href="{{ route('services') }}">CRM Development</a></li>
                        <li><a href="{{ route('services') }}">UI/UX Design</a></li>
                        <li><a href="{{ route('services') }}">Maintenance &amp; Support</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="footer-title">Contact Details</h6>
                    <p class="mb-2">
                        <i class="fa-solid fa-location-dot footer-icon"></i>250, 2nd Floor, Shiromani Complex,
                        Bhupendra Road Corner, Opposite Balaji Hanuman Temple, One Way Opposite Bapu Bawla, Trikon Baug,
                        Rajkot
                    </p>
                    <p class="mb-2">
                        <i class="fa-solid fa-envelope footer-icon"></i>info@technovait.com
                    </p>
                    <p class="mb-0">
                        <i class="fa-solid fa-phone footer-icon"></i>+1 (555) 123-4567
                    </p>
                </div>
            </div>

            <div class="footer-bottom mt-4 pt-3 d-flex flex-column flex-md-row justify-content-between gap-2">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Perfetto Solutions. All rights reserved.</p>
                <p class="mb-0">Designed for modern businesses with performance and security in mind.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
</body>

</html>
