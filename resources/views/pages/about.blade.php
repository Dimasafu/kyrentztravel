@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="travel-tour-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="travel-hero-content">

            <span class="hero-badge">
                Trusted Bintan Tour & Car Rental Service
            </span>

            <h1>
                Explore Bintan Island With Trusted
                Tour, Travel & Car Rental Services
            </h1>

            <p>
                Kyrentz Travel provides professional Bintan tour packages,
                private trips, airport transfers, and car rental services
                for travelers looking to explore the beauty of Bintan Island,
                Indonesia comfortably and safely.
            </p>

            <div class="hero-buttons">

                <a href="{{ url('/travel-tour') }}" class="btn btn-primary">
                    Explore Bintan Tours
                </a>

                <a href="https://wa.me/628123456789"
                    target="_blank"
                    class="btn btn-outline-light">

                    WhatsApp Us
                </a>

            </div>

        </div>

    </div>

</section>

<!-- ABOUT -->
<section class="about-section-modern">

    <div class="container">

        <div class="about-grid">

            <div class="about-image">

                <img src="{{ asset('assets/images/Bintan.webp') }}"
                    alt="Kyrentz Travel Bintan Tour and Car Rental">

            </div>

            <div class="about-content">

                <span class="section-tag">
                    ABOUT KYRENTZ TRAVEL
                </span>

                <h2>
                    Your Trusted Bintan Island Travel Partner
                </h2>

                <p>
                    Kyrentz Travel is a local travel agency in Bintan Island
                    specializing in Bintan tour packages, private island trips,
                    snorkeling tours, mangrove tours, airport transfers,
                    and premium car rental services.
                </p>

                <p>
                    We help local and international travelers discover the best
                    destinations in Bintan such as Lagoi Bay, Treasure Bay,
                    Blue Lake, Safari Lagoi, Trikora Beach, and Mangrove Tour
                    experiences with professional service and affordable prices.
                </p>

                <div class="about-features">

                    <div class="feature-item">
                        ✅ Fast & Easy Booking Process
                    </div>

                    <div class="feature-item">
                        ✅ Local Bintan Travel Experts
                    </div>

                    <div class="feature-item">
                        ✅ Comfortable & Clean Vehicles
                    </div>

                    <div class="feature-item">
                        ✅ Friendly Customer Support
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- WHY US -->
<section class="why-modern-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                WHY CHOOSE KYRENTZ
            </span>

            <h2>
                The Best Choice For Bintan Tour & Travel
            </h2>

            <p>
                Enjoy a comfortable and memorable holiday experience
                in Bintan Island with trusted local services.
            </p>

        </div>

        <div class="why-modern-grid">

            <div class="why-modern-card">

                <div class="why-icon">
                    🛡️
                </div>

                <h3>Safe & Trusted Service</h3>

                <p>
                    Professional drivers, experienced local guides,
                    and well-maintained vehicles for safe travel in Bintan.
                </p>

            </div>

            <div class="why-modern-card">

                <div class="why-icon">
                    🚘
                </div>

                <h3>Premium Car Rental</h3>

                <p>
                    Available daily car rental, private transport,
                    airport pickup, and family trip transportation.
                </p>

            </div>

            <div class="why-modern-card">

                <div class="why-icon">
                    🌴
                </div>

                <h3>Bintan Destination Expert</h3>

                <p>
                    Explore famous tourist attractions and hidden gems
                    around Bintan Island with local experts.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- CONTACT -->
<section class="contact-modern-section">

    <div class="container">

        <div class="contact-modern-card">

            <div class="contact-left">

                <span class="section-tag">
                    CONTACT KYRENTZ TRAVEL
                </span>

                <h2>
                    Plan Your Bintan Trip With Us
                </h2>

                <p>
                    Contact Kyrentz Travel for Bintan tour packages,
                    private trips, car rental services, airport transfer,
                    and travel consultation in Bintan Island.
                </p>

                <div class="contact-info-list">

                    <div>
                        <strong>WhatsApp</strong>
                        <p>+62 812-3456-7890</p>
                    </div>

                    <div>
                        <strong>Email</strong>
                        <p>info@kyrentztravel.id</p>
                    </div>

                    <div>
                        <strong>Location</strong>
                        <p>Bintan Island, Riau Islands, Indonesia</p>
                    </div>

                </div>

            </div>

            <div class="contact-right">

                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.1264763108093!2d104.2343534757458!3d1.067017262418059!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d98300571c97ad%3A0x5518b787f85d9aac!2skyrentz%20rent%20car%2C%20tour%20and%20travel!5e0!3m2!1sid!2sid!4v1778657489561!5m2!1sid!2sid"
                width="600"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>

            </div>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="bottom-cta-section">

    <div class="container">

        <div class="bottom-cta-box">

            <h2>
                Ready To Explore Bintan Island?
            </h2>

            <p>
                Book your Bintan tour package or car rental today
                with Kyrentz Travel for the best island experience.
            </p>

            <a href="https://wa.me/628123456789"
                target="_blank"
                class="btn btn-primary">

                Book via WhatsApp
            </a>

        </div>

    </div>

</section>

@endsection