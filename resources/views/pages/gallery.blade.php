@extends('layouts.app')

@section('content')

<!-- HERO -->
<header class="page-hero blog-hero">
    <div class="page-hero-inner">
        <h1>Our Blog</h1>
        <p class="hero-sub">
            Travel guides, tips, itinerary & stories from Batam Island.
        </p>
    </div>
</header>

<!-- MAIN -->
<main class="section blog-section">
    <div class="container">

        <div class="blog-grid">

            {{-- LOOP BLOG (sementara static, nanti bisa dari DB) --}}
            
            <!-- BLOG 1 -->
            <article class="blog-card">
                <div class="blog-thumb"
                    style="background-image:url('{{ asset('assets/images/blog1.jpg') }}')">
                </div>

                <div class="blog-body">
                    <div class="blog-meta">
                        <span class="cat">Guide</span>
                        <span class="date">Jan 2025</span>
                    </div>

                    <h3>
                        Panduan Snorkeling di 
                        :contentReference[oaicite:0]{index=0}
                    </h3>

                    <p>
                        Spot terbaik untuk snorkeling + tips aman untuk pemula dan keluarga.
                    </p>

                    <a href="#" class="blog-btn">Read More →</a>
                </div>
            </article>

            <!-- BLOG 2 -->
            <article class="blog-card">
                <div class="blog-thumb"
                    style="background-image:url('{{ asset('assets/images/blog2.jpg') }}')">
                </div>

                <div class="blog-body">
                    <div class="blog-meta">
                        <span class="cat">Nature</span>
                        <span class="date">Dec 2024</span>
                    </div>

                    <h3>
                        Petualangan 
                        :contentReference[oaicite:1]{index=1}
                        & Fireflies
                    </h3>

                    <p>
                        Ikuti rute terbaik menikmati keindahan alam Batam di malam hari.
                    </p>

                    <a href="#" class="blog-btn">Read More →</a>
                </div>
            </article>

            <!-- BLOG 3 -->
            <article class="blog-card">
                <div class="blog-thumb"
                    style="background-image:url('{{ asset('assets/images/blog3.jpg') }}')">
                </div>

                <div class="blog-body">
                    <div class="blog-meta">
                        <span class="cat">Itinerary</span>
                        <span class="date">Nov 2024</span>
                    </div>

                    <h3>
                        One Day Trip ke 
                        :contentReference[oaicite:2]{index=2}
                    </h3>

                    <p>
                        Rekomendasi itinerary 1 hari paling populer di Batam.
                    </p>

                    <a href="#" class="blog-btn">Read More →</a>
                </div>
            </article>

        </div>

    </div>
</main>

@endsection