@extends('layouts.app')
@section('title', 'Our Services - PowerHouse Gym')

@section('content')
<style>
  .services-section {
    text-align: center;
    padding: 60px 0;
  }

  .services-section h2 {
    font-weight: 800;
    font-size: 2.5rem;
    color: #001B48;
    margin-bottom: 40px;
  }

  .service-card {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    cursor: pointer;
    transition: transform 0.3s ease;
  }

  .service-card:hover {
    transform: scale(1.03);
  }

  .service-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 15px;
    filter: brightness(0.85);
    transition: 0.3s;
  }

  .service-card:hover img {
    filter: brightness(0.6);
  }

  .service-card h4 {
    position: absolute;
    bottom: 20px;
    left: 0;
    right: 0;
    color: #fff;
    font-weight: 700;
    font-size: 1.4rem;
    text-shadow: 0 3px 10px rgba(0, 0, 0, 0.7);
    letter-spacing: 1px;
  }
</style>

<div class="services-section container">
  <h2>GET OUR SERVICES FOR YOU</h2>
  <div class="row g-4">

    <div class="col-md-4">
      <div class="service-card">
        <img src="{{ asset('images/ser1.jpg') }}" alt="Personal Training">
        <h4>PERSONAL TRAINING</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-card">
        <img src="{{ asset('images/ser2.jpg') }}" alt="Wellness Services">
        <h4>WELLNESS SERVICES</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-card">
        <img src="{{ asset('images/ser4.jpg') }}" alt="Aquatic Fitness">
        <h4>AQUATIC FITNESS</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-card">
        <img src="{{ asset('images/ser5.jpg') }}" alt="Mind-Body Services">
        <h4>MIND–BODY SERVICES</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-card">
        <img src="{{ asset('images/ser9.jpeg') }}" alt="General Fitness">
        <h4>GENERAL FITNESS</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="service-card">
        <img src="{{ asset('images/ser10.jpeg') }}" alt="Specialized Training">
        <h4>SPECIALIZED TRAINING</h4>
      </div>
    </div>

  </div>
</div>
@endsection
