@extends('app')

@section('title', 'AIN AMIRA — MyPortFolio')

@section('content')
<section id="home">
    <div class="container hero">
        <div class="hero-text">
            <div class="badge fade-up delay-1">
                <span>Web &bull; Mobile &bull; Front-End Developer</span>
            </div>
            <h1>Hi, I'm <span>AIN AMIRA</span></h1>
            <p>
                Web, mobile, and front-end developer with desktop and multimedia skills. An adaptable IT student turning creative ideas into clean, responsive digital solutions.
            </p>
            <div class="hero-actions">
                <a href="{{ route('projects') }}" class="btn btn-primary">Explore My Work &rarr;</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact Me</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="avatar-circle">
                <img src="{{ asset('images/ainPicFormal.png') }}" alt="Ain Amira">
            </div>
            <span class="avatar-tag">NURUL AIN AMIRA BINTI ZULKIFLI</span>
        </div>
    </div>
</section>
@endsection