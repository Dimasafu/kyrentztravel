@extends('layouts.app')

@section('content')

<!-- HERO -->
<header class="hero-hero">
    
    <div class="hero-overlay"></div>

    <div class="hero-inner">
        <div class="hero-content">
            <div class="eyebrow">Welcome to Kyrentz Travel</div>

            <h1 class="hero-title">
                Explore Batam With Local Experts
            </h1>

            <p class="hero-desc">
                City tour, snorkeling, mangrove, private trip & transport service.
            </p>

            <div class="hero-cta">
                <a class="btn btn-primary large" href="#">BOOK NOW</a>
            </div>
        </div>
    </div>
</header>

<main>

<!-- PACKAGES -->
<section class="section">
    <h2>Our Tour Packages</h2>
    <p class="muted">Pilihan paket terbaik untuk semua traveler.</p>

    <div class="grid">

        @forelse($packages as $pkg)
        <article class="card">

            <img src="{{ asset('assets/images/card1.jpg') }}" alt="">

            <h4>{{ $pkg->title }}</h4>

            <p class="muted">{{ $pkg->duration }}</p>

            <div class="price">
                Start Rp {{ number_format($pkg->price) }}
            </div>

            <a href="{{ url('/packages/'.$pkg->slug) }}" class="btn btn-outline">
                Detail
            </a>

        </article>
        @empty
        <p>Tidak ada paket tersedia</p>
        @endforelse

    </div>
</section>

<!-- ABOUT -->
<section class="section homepage-about">
    <div class="homepage-about-inner">

        <div class="about-content">
            <span class="about-badge">Kyrentz Travel</span>

            <h3>Explore Batam With Local Experts</h3>

            <p>
                Kami menyediakan pengalaman perjalanan terbaik di Batam,
                mulai dari city tour, snorkeling, hingga private trip.
            </p>

            <div class="about-highlights">
                <div class="hl">✓ Bilingual Guide</div>
                <div class="hl">✓ Private Trip</div>
                <div class="hl">✓ Corporate Tour</div>
            </div>

            <a href="#" class="btn btn-primary about-btn">Read More</a>
        </div>

        <div class="about-image-card">
            <img src="{{ asset('assets/images/about-preview.jpg') }}">
            <div class="img-overlay">Trusted Local Operator</div>
        </div>

    </div>
</section>

<!-- TESTIMONIAL -->
<section class="section">
    <h3>What Our Clients Say</h3>

    <div class="grid">

        @foreach($testimonials as $testi)
        <div class="card">
            <p>"{{ $testi->message }}"</p>
            <div class="muted mt-2">
                — {{ $testi->name }} (⭐ {{ $testi->rating }})
            </div>
        </div>
        @endforeach

    </div>
</section>

<!-- GALLERY -->
<section class="section">
    <h3>Gallery</h3>

    <div class="grid">

        @foreach($gallery as $img)
            <img src="{{ asset('storage/'.$img->image) }}">
        @endforeach

    </div>
</section>

</main>

@endsection