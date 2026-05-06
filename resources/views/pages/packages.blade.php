@extends('layouts.app')

@section('content')

<!-- HERO -->
<header class="page-hero">
  <div class="page-hero-inner">
    <h1>Our Services — Batam</h1>
    <p class="hero-sub">Rental mobil & paket wisata terbaik di Batam.</p>
  </div>
</header>

<main class="section">

  <!-- ========================= -->
  <!-- 🚗 RENTAL MOBIL -->
  <!-- ========================= -->
  <section style="margin-bottom:50px">
    <h2>Car Rental</h2>
    <p class="muted">Sewa mobil nyaman untuk perjalanan kamu di Batam.</p>

    <div class="grid">
      @foreach($cars as $car)
        <article class="card">
          
          <img 
            src="{{ asset('storage/'.$car->image) }}" 
            alt="{{ $car->name }}"
          >

          <h4>{{ $car->name }}</h4>
          <p class="muted">{{ $car->description }}</p>

          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
            <div class="price">
              IDR {{ number_format($car->price) }} / day
            </div>

            <a 
              class="btn btn-primary"
              href="https://wa.me/628123456789?text=Saya ingin sewa mobil {{ $car->name }}"
              target="_blank"
            >
              Book
            </a>
          </div>

        </article>
      @endforeach
    </div>
  </section>

  <!-- ========================= -->
  <!-- 🌴 TOUR PACKAGES -->
  <!-- ========================= -->
  <section>
    <h2>Tour Packages</h2>
    <p class="muted">Pilihan paket wisata terbaik di Batam.</p>

    <div class="grid">
      @foreach($packages as $pkg)

        @php
          $image = $pkg->images->first();
        @endphp

        <article class="card">

          <img 
            src="{{ $image ? asset('storage/'.$image->image_path) : asset('assets/images/default.jpg') }}"
            alt="{{ $pkg->title }}"
          >

          <h4>{{ $pkg->title }}</h4>
          <p class="muted">{{ Str::limit($pkg->description, 80) }}</p>

          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
            
            <div class="price">
              IDR {{ number_format($pkg->price) }}
            </div>

            <div style="display:flex;gap:8px">
              
              <a href="{{ route('detail', $pkg->slug) }}" class="btn btn-outline">
                Detail
              </a>

              <a 
                class="btn btn-primary"
                href="https://wa.me/628123456789?text=Saya ingin booking {{ $pkg->title }}"
                target="_blank"
              >
                Book
              </a>

            </div>

          </div>

        </article>

      @endforeach
    </div>
  </section>

</main>

@endsection