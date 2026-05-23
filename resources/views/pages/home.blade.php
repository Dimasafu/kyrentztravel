@extends('layouts.app')

@section('content')

<!-- ======================================================
HERO
====================================================== -->

<section class="home-modern-hero  blog-modern-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="home-hero-grid">

            <div class="hero-left">

                <div class="hero-label">
                    ✈ Trusted Local Travel Partner in Bintan Island
                </div>

                <h1>
                    Explore The Beauty Of
                    <span>Bintan Island</span>
                    With Kyrentz Travel
                </h1>

                <p>
                    Discover the best Bintan Island tour experience with Kyrentz Travel.
                    Enjoy private trips, snorkeling adventures, island hopping,
                    mangrove tours, luxury resorts, and premium transportation services
                    in Bintan, Indonesia.
                </p>

                <div class="hero-buttons">

                    <a href="{{ url('/travel-tour') }}"
                        class="btn btn-primary">

                        Explore Tour Packages
                    </a>

                    <a href="{{ url('/rent-car') }}"
                        class="btn btn-outline-light">

                        Rent A Car
                    </a>

                </div>

                <div class="hero-mini-features">

                    <div>✔ Private Tour</div>
                    <div>✔ Local Guide</div>
                    <div>✔ Affordable Price</div>
                    <div>✔ Fast Response</div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ======================================================
DESTINATIONS
====================================================== -->

<section class="bintan-destination-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                TOP DESTINATIONS
            </span>

            <h2>
                Best Tourist Attractions In Bintan Island
            </h2>

            <p>
                Explore the most popular tourist destinations and hidden gems
                across Bintan Island, Indonesia.
            </p>

        </div>

        <div class="destination-grid">

            <!-- LARGE -->
            <div class="destination-card large">

                <img src="{{ asset('assets/images/bintan1.png') }}">

                <div class="destination-overlay">

                    <h3>Treasure Bay Bintan</h3>

                    <p>
                        Crystal lagoon, water sports & luxury activities
                    </p>

                </div>

            </div>

            <!-- SMALL -->
            <div class="destination-card">

                <img src="{{ asset('assets/images/bintan2.jpg') }}">

                <div class="destination-overlay">
                    <h3>Lagoi Bay</h3>
                </div>

            </div>

            <div class="destination-card">

                <img src="{{ asset('assets/images/bintan3.jpg') }}">

                <div class="destination-overlay">
                    <h3>Blue Lake Bintan</h3>
                </div>

            </div>

            <div class="destination-card">

                <img src="{{ asset('assets/images/bintan4.jpg') }}">

                <div class="destination-overlay">
                    <h3>Safari Lagoi</h3>
                </div>

            </div>

            <div class="destination-card">

                <img src="{{ asset('assets/images/bintan5.jpg') }}">

                <div class="destination-overlay">
                    <h3>Mangrove Tour</h3>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- ======================================================
BEST SELLER PACKAGE
====================================================== -->

<section class="best-package-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                BEST SELLER TOURS
            </span>

            <h2>
                Popular Bintan Tour Packages
            </h2>

            <p>
                Discover our most favorite Bintan Island travel packages
                for couples, families, and corporate trips.
            </p>

        </div>

        <div class="package-modern-grid">

            @foreach($packages->take(2) as $package)
            
            <div class="package-modern-card">

                <div class="package-top">

                    <h3>
                        {{ $package->title }}
                    </h3>

                    <div class="package-price">

                        IDR {{ number_format($package->price) }}

                        <span>/ pax</span>

                    </div>

                </div>

                <div class="package-feature-list">

                    <div>✔ {{ $package->duration }}</div>
                    <div>✔ Private Transportation</div>
                    <div>✔ Local Tour Guide</div>
                    <div>✔ Popular Tourist Destination</div>

                </div>

                <a href="{{ url('/travel-tour') }}"
                    class="btn btn-primary package-btn">

                    View Tour Detail
                </a>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!-- ======================================================
RENT CAR
====================================================== -->

<section class="home-rent-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                CAR RENTAL
            </span>

            <h2>
                Best Car Rental Service In Bintan
            </h2>

            <p>
                Comfortable vehicles for private trips,
                airport transfer, family holidays, and business travel.
            </p>

        </div>

        <div class="home-car-grid">

            @foreach($cars->take(3) as $car)

            <div class="home-car-card">

                <img
                    src="{{ asset('storage/'.$car->image) }}"
                    alt="{{ $car->name }}"
                >

                <div class="car-body">

                    <h3>
                        {{ $car->name }}
                    </h3>

                    <p>
                        {{ Str::limit($car->description, 80) }}
                    </p>

                    <div class="car-price">

                        IDR {{ number_format($car->price) }}/day

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        <div class="center-btn">

            <a href="{{ url('/rent-car') }}"
                class="btn btn-primary">

                Check Car Availability
            </a>

        </div>

    </div>

</section>

<!-- ======================================================
WHY CHOOSE US
====================================================== -->

<section class="why-home-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                WHY KYRENTZ TRAVEL
            </span>

            <h2>
                Trusted Bintan Local Travel Expert
            </h2>

            <p>
                We provide professional travel services with local experience,
                comfortable transportation, and unforgettable holiday moments.
            </p>

        </div>

        <div class="why-modern-grid">

            <div class="why-modern-card">

                <div class="why-icon">
                    🌴
                </div>

                <h3>
                    Best Destinations
                </h3>

                <p>
                    Explore beautiful beaches, mangrove forests,
                    lagoons, and famous attractions in Bintan Island.
                </p>

            </div>

            <div class="why-modern-card">

                <div class="why-icon">
                    🚗
                </div>

                <h3>
                    Premium Transport
                </h3>

                <p>
                    Comfortable and clean vehicles with professional drivers
                    for your holiday and business trips.
                </p>

            </div>

            <div class="why-modern-card">

                <div class="why-icon">
                    ⭐
                </div>

                <h3>
                    Trusted Service
                </h3>

                <p>
                    Friendly team, fast response,
                    affordable prices, and excellent customer experience.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- ======================================================
TESTIMONIAL
====================================================== -->

<section class="testimonial-modern-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                TESTIMONIAL
            </span>

            <h2>
                What Travelers Say About Us
            </h2>

        </div>

        <div class="testimonial-grid">

            @foreach($testimonials as $testi)

            <div class="testimonial-card">

                <div class="testimonial-stars">
                    ⭐⭐⭐⭐⭐
                </div>

                <p>
                    "{{ $testi->message }}"
                </p>

                <h4>
                    {{ $testi->name }}
                </h4>

            </div>

            @endforeach

        </div>
    </div>

</section>

@endsection