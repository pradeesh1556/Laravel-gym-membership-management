@extends('layouts.app')

@section('title', 'PowerHouse Gym Studio')

@section('content')
<style>
/* ==============================
   HERO SECTION
================================= */
.hero {
  position: relative;
  background: 
    linear-gradient(rgba(0, 18, 51, 0.85), rgba(0, 18, 51, 0.85)),
    url('https://images.pexels.com/photos/4753891/pexels-photo-4753891.jpeg?auto=compress&cs=tinysrgb&w=1600') center/cover no-repeat;
  color: #fff;
  padding: 120px 8%;
  border-bottom: 6px solid #ffc300;
  overflow: hidden;
}

.hero::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(to right, rgba(0, 0, 40, 0.75), rgba(0, 18, 51, 0.4));
  z-index: 1;
}

.hero .content {
  position: relative;
  z-index: 2;
  max-width: 600px;
}

.hero h6 {
  font-size: 1rem;
  letter-spacing: 3px;
  color: #ffc300;
  text-transform: uppercase;
  margin-bottom: 14px;
  font-weight: 600;
}

.hero h1 {
  font-size: 3.5rem;
  font-weight: 800;
  color: #ffffff;
  text-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
  margin-bottom: 20px;
  line-height: 1.2;
}

.hero p {
  font-size: 1.1rem;
  color: #f0f6ff;
  line-height: 1.8;
  margin-bottom: 35px;
}

/* Buttons */
.hero .btn-explore {
  background: #ffc300;
  color: #001233;
  font-weight: 600;
  border: none;
  padding: 14px 38px;
  border-radius: 10px;
  font-size: 1.05rem;
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
  transition: all 0.3s ease;
}

.hero .btn-explore:hover {
  background: #ffffff;
  color: #001233;
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

/* ==============================
   PROGRAMS SECTION
================================= */
.section-title {
  font-weight: 700;
  color: #001233;
  margin-top: 60px;
  font-size: 2rem;
}

.card {
  border: none;
  border-radius: 15px;
  background: #ffffff;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.card img {
  height: 220px;
  object-fit: cover;
  border-top-left-radius: 15px;
  border-top-right-radius: 15px;
}

.card-body {
  padding: 1.2rem;
  background: #f8f9fa;
}

.card-title {
  font-size: 1.25rem;
  color: #001233;
  font-weight: 700;
}

.card-text {
  font-size: 0.95rem;
  color: #6c757d;
}

/* Gold accent bar below titles */
.card-body::after {
  content: "";
  display: block;
  width: 50px;
  height: 3px;
  background: #ffc300;
  margin: 12px auto 0;
  border-radius: 2px;
}

/* ==============================
   RESPONSIVE DESIGN
================================= */
@media (max-width: 768px) {
  .hero {
    text-align: center;
    padding: 100px 5%;
  }

  .hero h1 {
    font-size: 2.5rem;
  }

  .hero p {
    font-size: 1rem;
  }

  .hero .btn-explore {
    padding: 12px 28px;
    font-size: 1rem;
  }
}
</style>

{{-- HERO SECTION --}}
<section class="hero d-flex align-items-center">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <div class="content">
          <h6>• WELCOME TO POWERHOUSE GYM</h6>
          <h1>Build Strength</h1>
          <p>
            Whether you’re here to build strength, improve endurance, or find balance — 
            we have something for everyone.
          </p>
          <a href="{{ route('member.plans') }}" class="btn btn-explore">
            Explore Plans
          </a>
          <a href="{{ route('contact') }}" class="btn btn-explore ms-3">
            Talk To A Specialist
          </a>
        </div>
      </div>
      <div class="col-lg-5 d-none d-lg-block text-center">
        <img src="https://images.pexels.com/photos/3838389/pexels-photo-3838389.jpeg?auto=compress&cs=tinysrgb&w=1200"
             alt="Fitness Trainer"
             style="border-radius:12px;max-width:100%;box-shadow:0 8px 25px rgba(0,0,0,0.4);">
      </div>
    </div>
  </div>
</section>

{{-- PROGRAMS SECTION --}}
<div class="container text-center">
  <h2 class="section-title">Our Programs</h2>
  <div class="row g-4 mt-3">
    <div class="col-md-4">
      <div class="card">
        <img src="https://images.pexels.com/photos/1552106/pexels-photo-1552106.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="">
        <div class="card-body">
          <h5 class="card-title fw-bold">Strength Training</h5>
          <p class="card-text">Personalized programs designed to build muscle and improve endurance.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card">
        <img src="https://images.pexels.com/photos/1954524/pexels-photo-1954524.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="">
        <div class="card-body">
          <h5 class="card-title fw-bold">Cardio Fitness</h5>
          <p class="card-text">Increase stamina and boost heart health with our expert trainers.</p>
        </div>
      </div>
    </div>
      
    <div class="col-md-4">
      <div class="card">
        <img src="https://images.pexels.com/photos/3823207/pexels-photo-3823207.jpeg?auto=compress&cs=tinysrgb&w=800" class="card-img-top" alt="">
        <div class="card-body">
          <h5 class="card-title fw-bold">Yoga & Flexibility</h5>
          <p class="card-text">Find your balance through yoga and improve your body’s mobility.</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
