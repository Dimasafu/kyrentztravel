@extends('layouts.app')

@section('content')

<!-- ======================================================
HERO
====================================================== -->

<section class="travel-tour-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="travel-hero-content">

            <span class="travel-badge">
                BINTAN ISLAND TRAVEL GUIDE
            </span>

            <h1>
                Discover The Best Things To Do
                In Bintan Island
            </h1>

            <p>
                Explore Bintan travel guides, hidden gems,
                beaches, island tours, car rental tips,
                itinerary ideas, and local experiences
                from Kyrentz Travel.
            </p>

        </div>

    </div>

</section>

<!-- ======================================================
BLOG SECTION
====================================================== -->

<section class="blog-modern-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                KYRENTZ BLOG
            </span>

            <h2>
                Latest Bintan Travel Articles
            </h2>

            <p>
                Helpful travel inspiration and destination guides
                for your unforgettable Bintan Island journey.
            </p>

        </div>

        <div class="blog-modern-grid">

            @forelse($blogs as $blog)

            <article class="blog-modern-card">

                <a href="{{ url('/blog/'.$blog->slug) }}"
                    class="blog-modern-image">

                    <img
                        src="{{ asset('storage/'.$blog->image) }}"
                        alt="{{ $blog->title }}">

                </a>

                <div class="blog-modern-body">

                    <div class="blog-modern-meta">

                        <span>
                            {{ $blog->category ?? 'Bintan Travel Guide' }}
                        </span>

                        <span>
                            {{ $blog->created_at->format('d M Y') }}
                        </span>

                    </div>

                    <h3>

                        <a href="{{ url('/blog/'.$blog->slug) }}">

                            {{ $blog->title }}

                        </a>

                    </h3>

                    <p>

                        {{ Str::limit(strip_tags($blog->description), 120) }}

                    </p>

                    <a href="{{ url('/blog/'.$blog->slug) }}"
                        class="blog-read-btn">

                        Read More
                        <i class="ri-arrow-right-line"></i>

                    </a>

                </div>

            </article>

            @empty

            <div class="empty-blog">

                Blog article is not available yet.

            </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="blog-pagination">

            {{ $blogs->links() }}

        </div>

    </div>

</section>

<!-- ======================================================
CTA SECTION
====================================================== -->

<section class="custom-tour-section">

    <div class="container">

        <div class="custom-tour-box">

            <div class="custom-tour-left">

                <span class="section-tag white">
                    PLAN YOUR BINTAN TRIP
                </span>

                <h2>
                    Need Help Planning Your Vacation?
                </h2>

                <p>
                    Contact Kyrentz Travel for private trips,
                    Bintan island tours, and premium car rentals.
                </p>

            </div>

            <div class="custom-tour-right">

                <a href="https://wa.me/628123456789?text=Hello Kyrentz Travel, I want to ask about Bintan tour package"
                   target="_blank"
                   class="btn btn-primary custom-trip-btn">

                    Contact Via WhatsApp

                </a>

            </div>

        </div>

    </div>

</section>

@endsection