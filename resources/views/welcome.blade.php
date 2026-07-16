@extends('layouts.app')

@section('title', 'Welcome')

@section('content')

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1>

Empowering Future Innovators Through Technology

</h1>

<p>

Tech2Thrive helps young people build practical digital skills,
develop confidence, and prepare for careers in technology through
hands-on learning experiences.

</p>

<div class="mt-4">

<a href="/register" class="btn btn-primary btn-lg me-3">

Get Started

</a>

<a href="#" class="btn btn-outline-dark btn-lg">

Learn More

</a>

</div>

</div>

<div class="col-lg-6 text-center">

<img src="{{ asset('images/hero.png') }}"
     class="img-fluid hero-image">

</div>

</div>

<div class="row mt-5">

<div class="col-md-4">

<div class="feature-card">

<h4>Digital Skills</h4>

<p>

Hands-on training in AI, programming, and modern technologies.

</p>

</div>

</div>

<div class="col-md-4">

<div class="feature-card">

<h4>Mentorship</h4>

<p>

Learn directly from experienced professionals and mentors.

</p>

</div>

</div>

<div class="col-md-4">

<div class="feature-card">

<h4>Career Ready</h4>

<p>

Build projects, portfolios, and workplace-ready skills.

</p>

</div>

</div>

</div>

</div>

</section>

@endsection