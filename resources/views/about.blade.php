@extends('layouts.main')

@section('title', 'About Us')

@section('content')

<section class="about-single-page">
    <div class="about-container">
        <!-- Foto -->
        <div class="about-image">
            <img src="{{ asset('img/store4.webp') }}" alt="Bloomery Kitchen">
        </div>

        <!-- Teks -->
        <div class="about-text">
            <h2>About Bloomery Pastrie</h2>
            <p>
                Bloomery Pastrie was founded with love for sweet vintage pastries. 
                Our bloomery creates delightful treats that combine classic techniques 
                with pastel-inspired aesthetics. Each pastry is made fresh, with care, 
                to bring joy to your taste buds.
            </p>

            <!-- Lokasi dan Jam Buka dengan ikon -->
            <div class="store-info">
    <div class="store-item">
        <div class="icon-box">
            <i class="bi bi-geo-alt-fill"></i>
        </div>
        <div class="info-text">
            <h4>Lokasi</h4>
            <p>Jl. Menco Raya Ruko Menco City No.2, Nilasari, Gonilan, Kec. Kartasura, Kabupaten Sukoharjo, Jawa Tengah 57169</p>
        </div>
    </div>
    <div class="store-item">
        <div class="icon-box">
            <i class="bi bi-clock-fill"></i>
        </div>
        <div class="info-text">
            <h4>Jam Buka</h4>
            <p>09:00 AM - 09:00 PM</p>
        </div>
    </div>
</div>

    </div>
</section>

@endsection
