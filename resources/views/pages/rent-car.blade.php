@extends('layouts.app')

@section('content')

<!-- ======================================================
HERO
====================================================== -->

<section class="tour-modern-hero rent-modern-hero">

    <div class="hero-overlay"></div>

    <div class="container">

        <div class="travel-hero-content">

            <div class="hero-badge">
                PREMIUM CAR RENTAL IN BINTAN
            </div>

            <h1>
                Find Your Perfect
                <span>Ride</span>
                In Bintan Island
            </h1>

            <p>
                Premium and comfortable car rental service in Bintan Island
                for private trips, family holidays, business travel,
                airport transfer, and corporate transportation.
            </p>

            <div class="hero-mini-features">

                <div>✔ Driver Included</div>
                <div>✔ Full AC</div>
                <div>✔ Comfortable Ride</div>
                <div>✔ Fast Response</div>

            </div>

        </div>

    </div>

</section>

<!-- ======================================================
FILTER
====================================================== -->

<section class="rent-filter-section">

    <div class="container">

        <form action="{{ url('/rent-car') }}"
            method="GET"
            class="rent-filter-box">

            <div class="filter-item">

                <label>
                    Start Date
                </label>

                <input
                    type="text"
                    id="startDate"
                    name="start_date"
                    placeholder="Select start date"
                    value="{{ request('start_date') }}"
                    required>

            </div>

            <div class="filter-item">

                <label>
                    End Date
                </label>

                <input
                    type="text"
                    id="endDate"
                    name="end_date"
                    placeholder="Select end date"
                    value="{{ request('end_date') }}"
                    required>

            </div>

            <button type="submit" class="check-btn">

                Check Available Cars

            </button>

        </form>

    </div>

</section>

<!-- ======================================================
CAR LIST
====================================================== -->

<section class="rent-car-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-tag">
                AVAILABLE VEHICLES
            </span>

            <h2>
                Premium Car Rental In Bintan
            </h2>

            <p>
                Choose the best vehicle for your holiday,
                business trip, or family travel in Bintan Island.
            </p>

        </div>

        <div class="travel-tour-grid">

            @forelse($cars as $car)

            <div class="car-card">

                <div class="car-image">

                    <img
                        src="{{ asset('storage/' . $car->image) }}"
                        alt="{{ $car->name }}">

                    <div class="car-status available">
                        Available
                    </div>

                </div>

                <div class="car-body">

                    <div class="car-top">

                        <h3>
                            {{ $car->name }}
                        </h3>

                        <div class="car-price">

                            IDR {{ number_format($car->price) }}

                            <span>/ day</span>

                        </div>

                    </div>

                    <p class="car-description">

                        {{ $car->description
                            ?? 'Comfortable transportation service for your trip around Bintan Island.' }}

                    </p>

                    <div class="car-features">

                        <span>
                            👥 {{ $car->capacity }} Seats
                        </span>

                        @if($car->luggage)
                        <span>
                            🧳 {{ $car->luggage }} Luggage
                        </span>
                        @endif

                        <span>✔ Driver Included</span>

                        <span>✔ Full AC</span>

                    </div>

                    <a href="https://wa.me/628123456789?text=Hello Kyrentz Travel, I would like to book {{ $car->name }} from {{ request('start_date') }} until {{ request('end_date') }}"
                        target="_blank"
                        class="btn btn-primary rent-btn">

                        Book Now

                    </a>

                </div>

            </div>

            @empty

            <div class="empty-car">

                <h3>
                    No Cars Available
                </h3>

                <p>
                    Sorry, there are currently no available vehicles
                    for your selected schedule.
                </p>

            </div>

            @endforelse

        </div>

    </div>

</section>

<!-- ======================================================
CUSTOM TRIP
====================================================== -->

<section class="custom-trip-section">

    <div class="container">

        <div class="custom-trip-box">

            <div class="custom-trip-content">

                <span class="section-tag">
                    CUSTOM TRANSPORT SERVICE
                </span>

                <h2>
                    Need A Custom Rent Scenario?
                </h2>

                <p>
                    We also provide custom transportation services
                    for hotels, resorts, corporate events,
                    family trips, and private island tours in Bintan.
                </p>

            </div>

            <a href="https://wa.me/628123456789"
                target="_blank"
                class="btn btn-primary custom-trip-btn">

                Contact Via WhatsApp

            </a>

        </div>

    </div>

</section>

<!-- ======================================================
TERMS
====================================================== -->

<section class="terms-section">

    <div class="container">

        <div class="terms-card">

            <h2>
                Car Rental Terms & Conditions
            </h2>

            <div class="terms-content">

                <ol>

                    <li>
                        Customers must provide valid booking information.
                    </li>

                    <li>
                        Rental prices are based on selected vehicle and duration.
                    </li>

                    <li>
                        Full payment must be completed before the trip starts.
                    </li>

                    <li>
                        Vehicles are prohibited for illegal activities.
                    </li>

                    <li>
                        Dangerous goods, drugs, and weapons are strictly prohibited.
                    </li>

                    <li>
                        Drivers may stop the trip if regulations are violated.
                    </li>

                    <li>
                        Customers are considered to agree with all terms after booking.
                    </li>

                </ol>

                <p>
                    Kyrentz Travel always prioritizes comfort,
                    safety, and the best service for every customer.
                </p>

                <div class="terms-footer">

                    Best Regards,
                    <br>

                    <strong>
                        Kyrentz Travel
                    </strong>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ======================================================
FLATPICKR
====================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const startPicker = flatpickr("#startDate", {

        minDate: "today",
        dateFormat: "Y-m-d",
        disableMobile: true,

        onChange: function(selectedDates, dateStr) {

            endPicker.set("minDate", dateStr);

        }

    });

    const endPicker = flatpickr("#endDate", {

        minDate: "today",
        dateFormat: "Y-m-d",
        disableMobile: true,

    });

});

</script>

@endsection