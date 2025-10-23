@extends('layouts.main')

@section('title', 'Home')

@section('content')
<section class="hero-section">
    <div class="container">
        <h2>Bloomery Pastrie</h2>
        <p>Sweet vintage pastries to brighten your day</p>
        <a href="{{ url('/service') }}" class="btn">See Our Menu</a>
    </div>
</section>
@endsection
