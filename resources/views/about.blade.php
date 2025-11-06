@extends('layouts.app')
@section('title', 'About Us - PowerHouse Gym')

@section('content')
<style>
  /* === General Section Styling === */
  .about-section {
    background: #f8f9fa;
    padding: 80px 0;
  }
  .about-section h2 {
    font-weight: 700;
    font-size: 2.5rem;
  }
  .about-section p.lead {
    font-size: 1.05rem;
    color: #6c757d;
  }

  /* === Image Styling === */
  .about-img {
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    transition: transform 0.3s ease;
    height: 400px;
    width: 100%;
    object-fit: cover;
    object-position: 50% 25%; /* 👈 Keeps face area slightly above center */
  }
  .about-img:hover {
    transform: scale(1.02);
  }

  /* === Feature Card Styling === */
  .feature-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    padding: 30px 20px;
    transition: transform 0.3s ease;
    height: 100%;
  }
  .feature-card:hover {
    transform: translateY(-5px);
  }
  .feature-card i {
    color: #0d6efd;
    font-size: 2.5rem;
    margin-bottom: 15px;
  }

  /* === Join Section Styling === */
  .join-section {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    padding: 60px 30px;
  }

  /* === Responsive Tweaks === */
  @media (max-width: 768px) {
    .about-section {
      padding: 60px 0;
    }
    .about-section h2 {
      font-size: 2rem;
    }
    .about-img {
      height: 300px;
      object-position: 50% 20%;
    }
  }
</style>

<div class="about-section">
  <div class="container">
    <!-- Header -->
    <div class="text-center mb-5">
      <h2 class="text-primary display-6">About PowerHouse Gym</h2>
      <p class="lead mx-auto" style="max-width: 720px;">
        PowerHouse Gym isn’t just a place to work out — it’s a lifestyle. We combine modern facilities,
        expert guidance, and a motivating atmosphere to help you become the best version of yourself.
      </p>
    </div>

    <!-- Our Story -->
    <div class="row align-items-center mb-5">
      <div class="col-lg-6 mb-4 mb-lg-0 text-center">
        <img src="{{ asset('images/tra2.jpg') }}" 
             class="about-img" 
             alt="PowerHouse Gym">
      </div>
      <div class="col-lg-6">
        <h4 class="fw-bold text-primary mb-3">Our Story</h4>
        <p class="text-muted mb-3">
          Founded with a mission to transform lives through fitness, PowerHouse Gym stands as a symbol of
          strength, passion, and community. From humble beginnings, we’ve grown into a fitness hub that
          welcomes people of all levels — from beginners to elite athletes.
        </p>
        <p class="text-muted">
          Every corner of our gym is designed to inspire. With top-notch equipment, motivating trainers, and
          personalized programs, we’re here to ensure that every workout brings you closer to your goals.
        </p>
      </div>
    </div>

    <!-- Why Choose Us -->
    <div class="py-5">
      <h4 class="fw-bold text-center text-primary mb-4">Why Choose PowerHouse Gym?</h4>
      <div class="row g-4 text-center">
        <div class="col-md-4">
          <div class="feature-card">
            <i class="bi bi-lightning-charge"></i>
            <h5 class="fw-bold mb-2">Modern Equipment</h5>
            <p class="text-muted small mb-0">Train with state-of-the-art machines designed for strength, cardio, and performance.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <i class="bi bi-person-check"></i>
            <h5 class="fw-bold mb-2">Certified Trainers</h5>
            <p class="text-muted small mb-0">Our expert trainers guide you every step of the way with professional precision.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <i class="bi bi-heart-pulse"></i>
            <h5 class="fw-bold mb-2">Personalized Plans</h5>
            <p class="text-muted small mb-0">Customized fitness and nutrition programs tailored to your lifestyle and goals.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Join Us -->
    <div class="join-section text-center mt-5">
      <h4 class="fw-bold text-primary mb-3">Join Our Fitness Family</h4>
      <p class="text-muted mx-auto" style="max-width: 700px;">
        At PowerHouse Gym, we believe fitness is more than physical — it’s mental, emotional, and empowering. 
        Be part of a community that lifts you up, celebrates your wins, and pushes you toward greatness.
      </p>
      <a href="{{ route('member.plans') }}" class="btn btn-primary rounded-pill px-4 py-2 mt-3 shadow">
        Start Your Journey
      </a>
    </div>
  </div>
</div>
@endsection
  