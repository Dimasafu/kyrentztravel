@extends('layouts.app')

@section('content')

<!-- ======================================================
HERO
====================================================== -->

<section class="travel-tour-hero blog-detail-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="travel-hero-content">

            <span class="travel-badge">
                BINTAN ISLAND TRAVEL GUIDE
            </span>

            <h1>
                {{ $blog->title }}
            </h1>

            <p>
                Explore Bintan Island travel experiences,
                hidden gems, beaches, local attractions,
                and useful travel tips with Kyrentz Travel.
            </p>

        </div>

    </div>

</section>

<!-- ======================================================
BLOG DETAIL
====================================================== -->

<section class="blog-detail-section">

    <div class="container">

        <div class="blog-detail-layout">

            <!-- MAIN CONTENT -->
            <div class="blog-detail-main">

                <div class="blog-detail-image">

                    <img
                        src="{{ asset('storage/'.$blog->image) }}"
                        alt="{{ $blog->title }}">

                </div>

                <div class="blog-detail-meta">

                    <span>
                        {{ $blog->category ?? 'Bintan Travel Guide' }}
                    </span>

                    <span>
                        {{ $blog->created_at->format('d M Y') }}
                    </span>

                </div>

                <div class="blog-detail-content">

                    {!! nl2br(e($blog->description)) !!}

                </div>

                <!-- CTA -->
                <div class="blog-detail-cta">

                    <h3>
                        Ready To Explore Bintan Island?
                    </h3>

                    <p>
                        Contact Kyrentz Travel for tour packages,
                        island hopping, snorkeling trips,
                        and private transportation in Bintan.
                    </p>

                    <a href="https://wa.me/628123456789?text=Hello Kyrentz Travel, I want to ask about Bintan trip"
                        target="_blank"
                        class="btn btn-primary">

                        Contact Via WhatsApp

                    </a>

                </div>

            </div>

            <!-- SIDEBAR -->
            <aside class="blog-sidebar">

                <!-- RELATED -->
                <div class="sidebar-card">

                    <h3>
                        Related Articles
                    </h3>

                    <div class="related-blog-list">

                        @foreach($related as $item)

                        <a href="{{ url('/blog/'.$item->slug) }}"
                            class="related-blog-item">

                            <img
                                src="{{ asset('storage/'.$item->image) }}"
                                alt="{{ $item->title }}">

                            <div>

                                <h4>
                                    {{ Str::limit($item->title, 55) }}
                                </h4>

                                <span>
                                    {{ $item->created_at->format('d M Y') }}
                                </span>

                            </div>

                        </a>

                        @endforeach

                    </div>

                </div>

                <!-- CONTACT -->
                <div class="sidebar-contact-card">

                    <span>
                        NEED HELP?
                    </span>

                    <h3>
                        Plan Your Bintan Trip With Us
                    </h3>

                    <p>
                        Private trip, island tour,
                        snorkeling, and premium transport.
                    </p>

                    <a href="https://wa.me/628123456789"
                        target="_blank"
                        class="btn btn-primary">

                        WhatsApp Us

                    </a>

                </div>

            </aside>

        </div>

    </div>

</section>

@endsection 