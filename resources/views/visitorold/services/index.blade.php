@extends('visitor.layouts.app')

@section('title', 'Services')
@section('seo_title', 'IT Services in Rajkot | Perfetto Solutions')
@section('meta_description', 'Explore our IT services: website development, e-commerce development, CRM systems, mobile apps, UI/UX design, and maintenance support.')
@section('meta_keywords', 'IT services, website development, e-commerce development, CRM development, mobile app development, UI UX design')
@section('canonical_url', route('services'))
@section('og_type', 'website')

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
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-laptop-code"></i></span>
            <h5 class="fw-bold">Website Development</h5>
            <p class="mb-0 text-muted-custom">
              Custom business websites that are responsive, fast, and optimized for growth.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-store"></i></span>
            <h5 class="fw-bold">E-commerce Development</h5>
            <p class="mb-0 text-muted-custom">
              Secure online stores with payment gateway integration and modern shopping flows.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-people-group"></i></span>
            <h5 class="fw-bold">CRM Development</h5>
            <p class="mb-0 text-muted-custom">
              Powerful CRM systems that improve customer management and business operations.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-mobile-screen"></i></span>
            <h5 class="fw-bold">Mobile App Development</h5>
            <p class="mb-0 text-muted-custom">
              High-performance Android and iOS apps built for excellent user experiences.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-pen-ruler"></i></span>
            <h5 class="fw-bold">UI/UX Design</h5>
            <p class="mb-0 text-muted-custom">
              Intuitive interfaces and conversion-friendly user journeys crafted with precision.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="info-card">
            <span class="icon-badge"><i class="fa-solid fa-screwdriver-wrench"></i></span>
            <h5 class="fw-bold">Maintenance &amp; Support</h5>
            <p class="mb-0 text-muted-custom">
              Ongoing updates, monitoring, and support to keep your systems secure and stable.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
