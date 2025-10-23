@extends('layouts.main')

@section('title', 'Our Menu')

@section('content')
<section class="service-section">
    <div class="container">
        <h2>Our Sweet Menu</h2>
        <div class="services">
            <div class="service-card">
                <img src="{{ asset('img/menu2.webp') }}" alt="Mille Crepes Tiramisu">
                <h3>Mille Crepes Tiramisu</h3>
            </div>
            <div class="service-card">
                <img src="{{ asset('img/menu8.webp') }}" alt="Cheesecake Mochi">
                <h3>Mille Crepes Strawberry</h3>
            </div>
            <div class="service-card">
                <img src="{{ asset('img/menu4.webp') }}" alt="Croissant">
                <h3>Mille Crepes Matcha</h3>
            </div>
            <div class="service-card">
                <img src="{{ asset('img/menu9.jpg') }}" alt="Macaron">
                <h3>Croissant</h3>
            </div>
            <div class="service-card">
                <img src="{{ asset('img/menu10.jpg') }}" alt="Macaron">
                <h3>Cromboloni</h3>
            </div>
        </div>
    </div>
</section>
@endsection
