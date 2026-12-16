@extends('layouts.public')

@section('title', 'Beranda')
@section('body-class', 'home-body')

@section('content')
<section class="home-hero">
    <div class="container home-hero-grid">
        <div class="home-hero-copy">
            <p class="home-kicker"><span></span> MASAKAN NUSANTARA · DARI DAPUR HARIAN</p>
            <h1>Rasa rumah,<br><em>selalu dirindukan.</em></h1>
            <p class="home-lead">Nasi hangat, lauk berempah, dan meja yang cukup panjang untuk semua. Masakan yang akrab, dimasak dengan waktu dan perhatian.</p>
            <div class="home-actions">
                <a class="home-button" href="{{ route('menus.public.index') }}">Lihat menu <span aria-hidden="true">↗</span></a>
                <a class="home-story-link" href="{{ route('profile') }}">Kenali dapurnya <span aria-hidden="true">↗</span></a>
            </div>
            <div class="home-note"><span>MASAKAN NUSANTARA</span><span>DIBUAT UNTUK DIBAGI</span></div>
        </div>

        <figure class="home-hero-photo">
            <img src="{{ asset('images/food/hero-meal.jpg') }}" alt="Beberapa hidangan tersaji di meja kayu untuk dinikmati bersama" fetchpriority="high">
            <figcaption><span>MEJA MAKAN</span><span>SELALU ADA TEMPAT</span></figcaption>
            <span class="home-photo-mark" aria-hidden="true">MR.</span>
        </figure>
    </div>
</section>
@endsection
