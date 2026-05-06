@extends('layouts.app')

@section('content')

<!-- HERO -->
<header class="page-hero about-hero">
    <div class="page-hero-inner">
        <h1>About Kyrentz Travel</h1>
        <p class="hero-sub">
            Your trusted local travel partner in Batam — professional service, friendly guides and curated experiences.
        </p>
    </div>
</header>

<main>

    <!-- INTRO + STATS -->
    <section class="section intro-section">
        <div class="container">
            <div class="intro-grid">

                <div class="intro-text">
                    <h2>We create memorable Batam experiences</h2>
                    <p>
                        Kyla Travel hadir untuk membantu wisatawan lokal & mancanegara menikmati Batam dengan aman, nyaman, dan penuh cerita
                    </p>
                    <p>
                        Kami menyediakan paket wisata, private trip, transport, serta layanan booking cepat via WhatsApp.
                    </p>
                </div>

                <div class="stats-cards">
                    <div class="stat-card">
                        <div class="stat-big">2k+</div>
                        <div class="stat-label">Travellers</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-big">4.8</div>
                        <div class="stat-label">Rating</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-big">50+</div>
                        <div class="stat-label">Destinations</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- WHY US -->
    <section class="section why-us-cards">
        <div class="container">
            <h2 class="center">Why choose Kyrentz Travel?</h2>

            <div class="why-grid">
                <article class="why-card">
                    <div class="icon-circle">⭐</div>
                    <h3>Trusted & Experienced</h3>
                    <p>Guide berpengalaman & support 24/7.</p>
                </article>

                <article class="why-card">
                    <div class="icon-circle">🛡️</div>
                    <h3>Safety First</h3>
                    <p>Armada aman & standar operasional jelas.</p>
                </article>

                <article class="why-card">
                    <div class="icon-circle">🧭</div>
                    <h3>Local Expert</h3>
                    <p>Tim lokal tahu spot terbaik di Batam.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- TEAM -->
    <section class="section team-section">
        <div class="container">
            <h2 class="center">Our Team</h2>

            <div class="team-grid">

                <article class="team-card">
                    <div class="team-photo"
                        style="background-image:url('{{ asset('assets/images/team-ari.jpg') }}')">
                    </div>
                    <div class="team-body">
                        <h4>Ari — Founder</h4>
                        <p class="muted">Passionate about tourism & hospitality.</p>
                        <div class="tag-row">
                            <span class="pill">Founder</span>
                            <span class="pill">English</span>
                        </div>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-photo"
                        style="background-image:url('{{ asset('assets/images/team-sari.jpg') }}')">
                    </div>
                    <div class="team-body">
                        <h4>Sari — Operations</h4>
                        <p class="muted">Handles booking & logistics.</p>
                        <div class="tag-row">
                            <span class="pill">Operations</span>
                        </div>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-photo"
                        style="background-image:url('{{ asset('assets/images/team-dito.jpg') }}')">
                    </div>
                    <div class="team-body">
                        <h4>Dito — Guide</h4>
                        <p class="muted">Bilingual & certified guide.</p>
                        <div class="tag-row">
                            <span class="pill">Guide</span>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <!-- VISION -->
    <section class="section vision-section">
        <div class="container text-center">
            <h2>Our Vision</h2>
            <p>
                Menjadi partner wisata terpercaya di Batam yang mengedepankan kenyamanan, pengalaman lokal, dan keberlanjutan.
            </p>

            <div class="vision-grid">
                <div class="vision-card">
                    <h4>Customer First</h4>
                    <p>Kepuasan tamu prioritas utama.</p>
                </div>
                <div class="vision-card">
                    <h4>Responsible Travel</h4>
                    <p>Mendukung wisata berkelanjutan.</p>
                </div>
                <div class="vision-card">
                    <h4>Quality Experience</h4>
                    <p>Standar layanan terbaik.</p>
                </div>
            </div>

            <div style="margin-top:28px">
                <a class="btn btn-primary" href="#">
                    Book a Trip
                </a>
            </div>
        </div>
    </section>

</main>

@endsection