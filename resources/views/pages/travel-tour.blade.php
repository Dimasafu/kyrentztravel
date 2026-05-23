@extends('layouts.app')

@section('content')

<!-- ======================================================
HERO
====================================================== -->

<header class="travel-tour-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="travel-hero-content">

            <span class="hero-badge">
                ✨ Explore Beautiful Bintan Island
            </span>

            <h1>
                Discover The Best
                Bintan Island Tour Experience
            </h1>

            <p>
                Explore the beauty of Bintan Island with Kyrentz Travel —
                from white sand beaches, mangrove tours, snorkeling,
                island hopping, luxury resorts, to unforgettable private trips.
            </p>

        </div>

    </div>

</header>

<!-- ======================================================
CUSTOM TOUR CTA
====================================================== -->

<section class="custom-tour-section">

    <div class="container">

        <div class="custom-tour-box">

            <div class="custom-tour-left">

                <span class="section-tag white">
                    CUSTOM PRIVATE TOUR
                </span>

                <h2>
                    Want A Custom Trip In Bintan?
                </h2>

                <p>
                    Create your own itinerary with Kyrentz Travel.
                    Perfect for family trips, honeymoon, corporate gathering,
                    or private island adventures.
                </p>

            </div>

            <div class="custom-tour-right">

                <a href="https://wa.me/628123456789?text=Hello Kyrentz Travel, I want to customize my Bintan tour package."
                   target="_blank"
                   class="btn btn-primary custom-trip-btn">

                    Customize Via WhatsApp
                </a>

            </div>

        </div>

    </div>

</section>

<!-- ======================================================
TOUR PACKAGE
====================================================== -->

<section class="travel-tour-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                TOUR PACKAGE
            </span>

            <h2>
                Popular Bintan Tour Packages
            </h2>

            <p>
                Best selling travel packages for local and international travelers.
            </p>

        </div>

        <div class="travel-tour-grid">

            @forelse($packages as $package)

            <div class="travel-tour-card">

                <div class="tour-image">

                    <img
                        src="{{ asset('storage/'.$package->image) }}"
                        alt="{{ $package->title }}"
                    >

                </div>

                <div class="tour-content">

                    <div class="tour-top">

                        <div>

                            <h3>
                                {{ $package->title }}
                            </h3>

                            <div class="tour-duration">
                                {{ $package->duration }}
                            </div>

                        </div>

                        <div class="tour-price">

                            Rp {{ number_format($package->price) }}

                            <span>/ pax</span>

                        </div>

                    </div>

                    <p class="tour-description">
                        {{ Str::limit($package->description, 100) }}
                    </p>

                    <div class="tour-feature-list">

                        <div>✔ Transport</div>
                        <div>✔ Tour Guide</div>
                        <div>✔ Documentation</div>

                    </div>

                    <div class="tour-action">

                        <button
                            class="btn btn-outline"
                            onclick="openModal('modal{{ $package->id }}')">

                            View Detail
                        </button>

                        <a href="https://wa.me/628123456789?text=Hello Kyrentz Travel, I want to book {{ $package->title }}"
                           target="_blank"
                           class="btn btn-primary">

                            Book Now
                        </a>

                    </div>

                </div>

            </div>

            <!-- ======================================================
            MODAL
            ====================================================== -->

            <div class="tour-modal" id="modal{{ $package->id }}">

                <div class="tour-modal-content">

                    <button
                        class="modal-close"
                        onclick="closeModal('modal{{ $package->id }}')">

                        ✕
                    </button>

                    <div class="modal-image">

                        <img
                            src="{{ asset('storage/'.$package->image) }}"
                            alt="{{ $package->title }}"
                        >

                    </div>

                    <div class="modal-body">

                        <div class="modal-top">

                            <div>

                                <h2>
                                    {{ $package->title }}
                                </h2>

                                <div class="tour-duration">
                                    {{ $package->duration }}
                                </div>

                            </div>

                            <div class="modal-price">

                                Rp {{ number_format($package->price) }}

                                <span>/ pax</span>

                            </div>

                        </div>

                        <div class="modal-description">

                            {{ $package->description }}

                        </div>

                        @if($package->includes)

                        <div class="modal-section">

                            <h4>Package Includes</h4>

                            <p>
                                {!! nl2br(e($package->includes)) !!}
                            </p>

                        </div>

                        @endif

                        @if($package->itinerary)

                        <div class="modal-section">

                            <h4>Itinerary</h4>

                            <p>
                                {!! nl2br(e($package->itinerary)) !!}
                            </p>

                        </div>

                        @endif

                        <div class="modal-action">

                            <a href="https://wa.me/628123456789?text=Hello Kyrentz Travel, I want to book {{ $package->title }}"
                               target="_blank"
                               class="btn btn-primary">

                                Book This Package
                            </a>

                        </div>

                    </div>

                </div>

            </div>

            @empty

            <div class="empty-tour-card">

                Tour package is not available yet.

            </div>

            @endforelse

        </div>

    </div>

</section>

<script>

function openModal(id){

    document.getElementById(id).classList.add('active');

    document.body.style.overflow = 'hidden';
}

function closeModal(id){

    document.getElementById(id).classList.remove('active');

    document.body.style.overflow = 'auto';
}

window.onclick = function(event){

    document.querySelectorAll('.tour-modal').forEach(modal => {

        if(event.target == modal){

            modal.classList.remove('active');

            document.body.style.overflow = 'auto';
        }
    });
}

</script>

@endsection