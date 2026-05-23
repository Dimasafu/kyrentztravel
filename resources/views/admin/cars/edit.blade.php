@extends('layouts.admin')

@section('content')

<div class="admin-page">

    <div class="page-header">

        <div>
            <h1>Edit Mobil</h1>
            <p>Update data mobil rental Kyrentz Travel</p>
        </div>

        <a href="{{ route('admin.cars.index') }}" class="back-btn">
            ← Kembali
        </a>

    </div>

    <div class="form-card">

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form 
            action="{{ route('admin.cars.update', $car->id) }}" 
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- Nama Mobil --}}
                <div class="form-group">
                    <label>Nama Mobil</label>

                    <input 
                        type="text"
                        name="name"
                        value="{{ old('name', $car->name) }}"
                        placeholder="Contoh: Toyota Innova Reborn"
                    >
                </div>

                {{-- Harga --}}
                <div class="form-group">
                    <label>Harga / Hari</label>

                    <input 
                        type="number"
                        name="price"
                        value="{{ old('price', $car->price) }}"
                        placeholder="750000"
                    >
                </div>

                {{-- Kapasitas --}}
                <div class="form-group">
                    <label>Kapasitas Penumpang</label>

                    <input 
                        type="number"
                        name="capacity"
                        value="{{ old('capacity', $car->capacity) }}"
                        placeholder="7"
                    >
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label>Status</label>

                    <select name="status">

                        <option 
                            value="available"
                            {{ $car->status == 'available' ? 'selected' : '' }}
                        >
                            Available
                        </option>

                        <option 
                            value="booked"
                            {{ $car->status == 'booked' ? 'selected' : '' }}
                        >
                            Booked
                        </option>

                        <option 
                            value="maintenance"
                            {{ $car->status == 'maintenance' ? 'selected' : '' }}
                        >
                            Maintenance
                        </option>

                    </select>
                </div>

                {{-- Tanggal Rental --}}
                <div class="form-group">
                    <label>Tanggal Mulai Rental</label>

                    <input 
                        type="date"
                        name="start_date"
                        value="{{ old('start_date', $car->start_date) }}"
                    >
                </div>

                {{-- Tanggal Selesai --}}
                <div class="form-group">
                    <label>Tanggal Selesai Rental</label>

                    <input 
                        type="date"
                        name="end_date"
                        value="{{ old('end_date', $car->end_date) }}"
                    >
                </div>

                {{-- Upload Gambar --}}
                <div class="form-group full-width">
                    <label>Gambar Mobil</label>

                    <input 
                        type="file"
                        name="image"
                    >

                    @if($car->image)
                        <div class="preview-image">

                            <img 
                                src="{{ asset('storage/' . $car->image) }}"
                                alt="{{ $car->name }}"
                            >

                        </div>
                    @endif
                </div>

            </div>

            <div class="form-action">

                <button type="submit" class="submit-btn">
                    Update Mobil
                </button>

            </div>

        </form>

    </div>

</div>

@endsection