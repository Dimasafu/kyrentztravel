@extends('layouts.admin')

@section('content')

<div class="dashboard-page">

    {{-- STATS --}}
    <div class="stats-grid">

        <div class="stat-box">
            <div class="stat-info">
                <span>Total Cars</span>
                <h2>{{ $totalCars }}</h2>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-info">
                <span>Travel Packages</span>
                <h2>{{ $totalPackages }}</h2>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-info">
                <span>Testimonials</span>
                <h2>{{ $totalTestimonials }}</h2>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-info">
                <span>Blog Posts</span>
                <h2>{{ $totalBlogs }}</h2>
            </div>
        </div>

    </div>

    {{-- CONTENT GRID --}}
    <div class="dashboard-grid">

        {{-- RECENT CARS --}}
        <div class="dashboard-card">

            <div class="card-header">
                <h3>Recent Cars</h3>
            </div>

            <div class="table-wrap">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Mobil</th>
                            <th>Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($recentCars as $car)
                        <tr>

                            <td>{{ $car->name }}</td>

                            <td>
                                Rp {{ number_format($car->price) }}
                            </td>

                            <td>

                                <span class="badge {{ $car->status }}">
                                    {{ ucfirst($car->status) }}
                                </span>

                            </td>

                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- AVAILABLE --}}
        <div class="dashboard-card">

            <div class="card-header">
                <h3>Available Cars</h3>
            </div>

            <div class="available-list">

                @foreach($availableCars as $car)

                <div class="available-item">

                    <img src="{{ asset('storage/' . $car->image) }}">

                    <div>
                        <h4>{{ $car->name }}</h4>

                        <p>
                            Rp {{ number_format($car->price) }}/day
                        </p>
                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

@endsection