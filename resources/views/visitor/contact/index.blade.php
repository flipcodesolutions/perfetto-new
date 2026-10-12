@extends('visitor.layouts.app')

@section('title', 'Contact')
@section('seo_title', 'Contact Perfetto Solutions | Rajkot & Surendranagar')
@section('meta_description',
    'Contact Perfetto Solutions for web, app, CRM, and custom software development. Reach us by
    form, email, phone, or office location.')
@section('meta_keywords',
    'contact IT company Rajkot, software development consultation Gujarat, web development contact,
    mobile app project inquiry, CRM development contact')
@section('canonical_url', route('contact'))
@section('og_type', 'website')
@section('og_image', asset('images/logo.png'))
@section('og_image_alt', 'Contact Perfetto Solutions')

@push('structured_data')
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "ContactPage",
          "name": "Contact Perfetto Solutions | Rajkot & Surendranagar",
          "url": "{{ route('contact') }}",
          "description": "Contact Perfetto Solutions for web, app, CRM, and custom software development. Reach us by form, email, phone, or office location.",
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
              "name": "Contact",
              "item": "{{ route('contact') }}"
            }
          ]
        }
      ]
    }
  </script>
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "What IT services does Perfetto Solutions provide?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "We offer website development, mobile app development, CRM and e-commerce solutions, UI/UX design, and ongoing maintenance and support for businesses in Gujarat and worldwide."
          }
        },
        {
          "@@type": "Question",
          "name": "Where are Perfetto Solutions offices located?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "We have offices in Surendranagar (Ajay Arcade, Jawahar Chock) and Rajkot (Shiromani Complex, Bhupendra Road Corner, Trikon Baug), Gujarat, India."
          }
        },
        {
          "@@type": "Question",
          "name": "How can I get in touch for a new project?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Use the contact form on this page, email info@perfettosolutions.in, or call +91 94269 75796. Share your goals and timeline and we will respond with next steps."
          }
        },
        {
          "@@type": "Question",
          "name": "What are your business hours?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Our team is available Monday through Friday, 9:00 AM to 6:00 PM."
          }
        }
      ]
    }
  </script>
@endpush

@section('content')
    <!-- Page Header -->
    <section class="hero-section py-5">
        <div class="container text-center">
            <h1 class="hero-title reveal-up">Contact Us</h1>
            <p class="hero-subtitle mx-auto reveal-up delay-1">
                Let us know your project needs and we will help you build the right IT solution.
            </p>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-4">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="info-card">
                        <h4 class="fw-bold mb-3">Send a Message</h4>
                        <form method="POST" action="{{ route('contact.submit') }}" id="contactForm" novalidate>
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name') }}" placeholder="Your name" />
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email') }}" placeholder="you@example.com" />
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        value="{{ old('phone') }}" placeholder="+91 94269 75796" />
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject"
                                        value="{{ old('subject') }}" placeholder="Project inquiry" />
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="5"
                                        placeholder="Tell us about your requirements...">{{ old('message') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit"
                                        class="btn btn-primary px-4 d-inline-flex align-items-center gap-2" id="submitBtn">
                                        <span class="spinner-border spinner-border-sm d-none" role="status"
                                            aria-hidden="true" id="submitSpinner"></span>
                                        <span id="submitBtnText">Submit</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Contact Details -->
                <div class="col-lg-5">
                    <div class="info-card h-100">
                        <h4 class="fw-bold mb-3">Contact Information</h4>
                        <p class="contact-info-item mb-3">
                            <i class="fa-solid fa-location-dot"></i><strong>Surendranagar Office:</strong> Ajay Arcade,
                            Jawahar Chock,
                            Surendranagar 363001, Gujarat, India
                        </p>
                        <!-- <p class="contact-info-item mb-3">
                            <i class="fa-solid fa-location-dot"></i><strong>Rajkot Office :</strong> 250, 2nd Floor,
                            Shiromani Complex, Bhupendra Road Corner, Opposite Balaji Hanuman Temple, One Way Opposite Bapu
                            Bawla,
                            Trikon Baug, Rajkot
                        </p> -->
                        <p class="contact-info-item mb-3">
                            <i class="fa-solid fa-envelope"></i>info@perfettosolutions.in
                        </p>
                        <p class="contact-info-item mb-4"><i class="fa-solid fa-phone"></i>+91 94269 75796</p>
                        <h5 class="fw-bold text-primary mb-3">Business Hours</h5>
                        <p class="mb-0 text-muted-custom">Monday - Friday: 9:00 AM - 6:00 PM</p>
                    </div>
                </div>
            </div>

            <!-- FAQ (visible content matches FAQPage structured data) -->
            <div class="row mt-5">
                <div class="col-12">
                    <h2 class="section-title mb-3">Frequently asked questions</h2>
                    <p class="section-subtitle mb-4">
                        Quick answers about how to reach us and what we build.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="info-card mb-3">
                        <h3 class="h5 fw-bold">What IT services does Perfetto Solutions provide?</h3>
                        <p class="mb-0 text-muted-custom">We offer website development, mobile app development, CRM and
                            e-commerce solutions, UI/UX design, and ongoing maintenance and support for businesses in
                            Gujarat and worldwide.</p>
                    </div>
                    <div class="info-card mb-3">
                        <h3 class="h5 fw-bold">Where are Perfetto Solutions offices located?</h3>
                        <p class="mb-0 text-muted-custom">We have offices in Surendranagar (Ajay Arcade, Jawahar Chock)
                            and Rajkot (Shiromani Complex, Bhupendra Road Corner, Trikon Baug), Gujarat, India.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="info-card mb-3">
                        <h3 class="h5 fw-bold">How can I get in touch for a new project?</h3>
                        <p class="mb-0 text-muted-custom">Use the contact form on this page, email
                            info@perfettosolutions.in, or call +91 94269 75796. Share your goals and timeline and we will
                            respond with next steps.</p>
                    </div>
                    <div class="info-card mb-3">
                        <h3 class="h5 fw-bold">What are your business hours?</h3>
                        <p class="mb-0 text-muted-custom">Our team is available Monday through Friday, 9:00 AM to 6:00
                            PM.</p>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="row mt-4">
                <div class="col-12">
                    <iframe class="map-frame"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.975537847508!2d71.63136827560314!3d22.726206779382583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395941657d89cd51%3A0xc36841c530c5b376!2sPERFETTO%20SOLUTIONS!5e1!3m2!1sen!2sin!4v1791788241985!5m2!1sen!2sin"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>
        </div>
    </section>

    @php
        $toastType = null;
        $toastMessage = null;
        if (session('success')) {
            $toastType = 'success';
            $toastMessage = session('success');
        } elseif (session('error')) {
            $toastType = 'danger';
            $toastMessage = session('error');
        } elseif ($errors->any()) {
            $toastType = 'danger';
            $toastMessage = $errors->first();
        }
    @endphp

    @if ($toastMessage)
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080;">
            <div id="contactToast" class="toast align-items-center text-bg-{{ $toastType }} border-0" role="alert"
                aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">{{ $toastMessage }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <script>
        (function() {
            const form = document.getElementById('contactForm');
            const submitBtn = document.getElementById('submitBtn');
            const spinner = document.getElementById('submitSpinner');
            const btnText = document.getElementById('submitBtnText');

            if (form && submitBtn && spinner && btnText) {
                form.addEventListener('submit', function() {
                    submitBtn.disabled = true;
                    spinner.classList.remove('d-none');
                    btnText.textContent = 'Sending...';
                });
            }

            window.addEventListener('load', function() {
                const toastEl = document.getElementById('contactToast');
                if (!toastEl) {
                    return;
                }

                if (window.bootstrap && window.bootstrap.Toast) {
                    const toast = new bootstrap.Toast(toastEl, {
                        delay: 4500
                    });
                    toast.show();
                    return;
                }

                // Fallback: show toast even if Bootstrap JS is unavailable.
                toastEl.classList.add('show');
                toastEl.style.display = 'block';
            });
        })();
    </script>
@endsection
