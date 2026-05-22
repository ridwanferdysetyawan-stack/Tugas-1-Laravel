@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- Hero -->
<div class="hero" id="home">

    <div id="carouselExampleCaptions"
         class="carousel slide hero-carousel"
         data-bs-ride="carousel">

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="{{ asset('img/bg-2.png') }}" class="d-block w-100">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/bg-1.png') }}" class="d-block w-100">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/e1773e15fc94524309915215ca468b7e.jpg') }}" class="d-block w-100">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/fotohome1.jpg') }}" class="d-block w-100">
            </div>

        </div>

    </div>

    <div class="hero-content">
        <h1><strong>Halo, Saya Ridwan Ferdy Setyawan</strong></h1>
        <h2>Mechatronics students who are interested in the world of automation, technology, and innovative project development.</h2>
    </div>

</div>

@endsection