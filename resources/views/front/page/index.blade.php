@extends('front.layout.layout')

@section('title', 'index')

@section('content')
 <section id="hero" class="hero section">

  <!-- Image de fond (depuis storage) -->
  <img src="{{ asset('build/assets/img/hero.png') }}"
       alt="" data-aos="fade-in">

  <div class="container text-center" data-aos="zoom-out" data-aos-delay="100">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <!-- Données dynamiques depuis la BDD -->
        <h2 style="text-shadow: 1px 1px #fff">Eya Najah</h2>
        <p>Welcome to my portfolio🌸!</p>
        <a href="{{ route('about') }}" class="btn-get-started">
         About Me
        </a>
      </div>
    </div>
  </div>

</section>
@include('front.section.about')
@include('front.section.resume')
@include('front.section.certificate')
@include('front.section.contact') 


@endsection