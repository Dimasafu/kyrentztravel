@extends('layouts.app')

@section('content')

<!-- HERO -->
<header class="page-hero">
    <div class="page-hero-inner">
        <h1>Contact Us</h1>
        <p class="hero-sub">
            Have a question or want to book a tour? Send us a message and we'll respond quickly via WhatsApp.
        </p>
    </div>
</header>

<!-- MAIN -->
<main class="section contact-section">
    <div class="container">

        <div class="contact-grid">

            <!-- LEFT -->
            <aside class="contact-info">

                <div class="card contact-card">
                    <h3>Get in touch</h3>
                    <p class="muted">
                        Fast response via WhatsApp — biasanya dibalas dalam beberapa jam.
                    </p>

                    <div class="info-row">
                        <strong>WhatsApp</strong>
                        <a href="https://wa.me/628123456789" class="muted">
                            +62 812-3456-7890
                        </a>
                    </div>

                    <div class="info-row">
                        <strong>Email</strong>
                        <a href="mailto:info@kyrentztravel.id" class="muted">
                            info@kyrentztravel.id
                        </a>
                    </div>

                    <div class="info-row">
                        <strong>Office</strong>
                        <div class="muted">
                            Batam, Indonesia
                        </div>
                    </div>

                    <div style="margin-top:18px">
                        <a class="btn btn-primary" href="https://wa.me/628123456789" target="_blank">
                            Chat on WhatsApp
                        </a>
                    </div>
                </div>

                <!-- MAP -->
                <div class="map-card card">
                    <iframe 
                        class="map-placeholder"
                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d15956.600246804404!2d103.9645868631621!3d1.0486714003234006"
                        loading="lazy">
                    </iframe>
                </div>

            </aside>

            <!-- RIGHT -->
            <section class="contact-form-wrap">
                <div class="card form-card">
                    <h3>Send us a message</h3>

                    <form class="form" method="POST" action="#">
                        @csrf

                        <div class="field">
                            <label>Nama</label>
                            <input type="text" name="name" placeholder="Nama lengkap" required>
                        </div>

                        <div class="field">
                            <label>Email / WhatsApp</label>
                            <input type="text" name="contact" placeholder="+62 812..." required>
                        </div>

                        <div class="field">
                            <label>Pesan</label>
                            <textarea name="message" rows="6" placeholder="Tulis pesan..." required></textarea>
                        </div>

                        <div class="form-actions">
                            <button class="btn btn-primary" type="submit">
                                Kirim Pesan
                            </button>
                            <button class="btn btn-outline" type="reset">
                                Reset
                            </button>
                        </div>

                        <p class="muted small-note">
                            Dengan mengirim pesan, Anda setuju untuk dihubungi via WhatsApp atau email.
                        </p>

                    </form>
                </div>
            </section>

        </div>

    </div>
</main>

@endsection