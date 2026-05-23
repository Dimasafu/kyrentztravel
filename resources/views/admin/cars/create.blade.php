@extends('layouts.admin')

@section('content')

<div class="form-page">

    <div class="form-header">

        <div>
            <h1>Tambah Mobil Rental</h1>

            <p>
                Tambahkan data mobil baru untuk rental Kyrentz Travel
            </p>
        </div>

        <a href="{{ route('admin.cars.index') }}" class="back-btn">
            ← Kembali
        </a>

    </div>

    <div class="form-card">

        <form action="{{ route('admin.cars.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                {{-- Nama Mobil --}}
                <div class="form-group">
                    <label>Nama Mobil</label>

                    <input type="text"
                        name="name"
                        placeholder="Contoh: Toyota Alphard"
                        value="{{ old('name') }}">
                </div>

                {{-- Harga --}}
                <div class="form-group">
                    <label>Harga / Hari</label>

                    <input type="number"
                        name="price"
                        placeholder="500000"
                        value="{{ old('price') }}">
                </div>

                {{-- Kapasitas --}}
                <div class="form-group">
                    <label>Kapasitas Penumpang</label>

                    <input type="number"
                        name="capacity"
                        placeholder="7"
                        value="{{ old('capacity') }}">
                </div>

                {{-- Bagasi --}}
                <div class="form-group">
                    <label>Kapasitas Bagasi</label>

                    <input type="number"
                        name="luggage"
                        placeholder="4"
                        value="{{ old('luggage') }}">
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label>Status</label>

                    <select name="status">

                        <option value="available">
                            Available
                        </option>

                        <option value="booked">
                            Booked
                        </option>

                        <option value="maintenance">
                            Maintenance
                        </option>

                    </select>
                </div>

                {{-- Tanggal Mulai --}}
                <div class="form-group">
                    <label>Tanggal Mulai Rental</label>

                    <input type="date"
                        name="start_date">
                </div>

                {{-- Tanggal Selesai --}}
                <div class="form-group">
                    <label>Tanggal Selesai Rental</label>

                    <input type="date"
                        name="end_date">
                </div>

                {{-- Upload --}}
                <div class="form-group">
                    <label>Foto Mobil</label>

                    <input type="file"
                        name="image">
                </div>

            </div>


            <button type="submit" class="submit-btn">
                Simpan Mobil
            </button>

        </form>

    </div>

</div>

@endsection