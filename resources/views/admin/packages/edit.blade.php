@extends('layouts.admin')

@section('content')

<div class="form-page">

    <div class="form-header">

        <div>
            <h1>Edit Paket Wisata</h1>
            <p>Update informasi paket tour Kyrentz Travel</p>
        </div>

        <a href="{{ route('admin.packages.index') }}" class="back-btn">
            ← Kembali
        </a>

    </div>

    <div class="form-card">

        <form action="{{ route('admin.packages.update', $package->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Paket</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $package->title) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Harga Paket</label>
                    <input type="number"
                           name="price"
                           value="{{ old('price', $package->price) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Durasi</label>
                    <input type="text"
                           name="duration"
                           placeholder="Contoh: 3 Hari 2 Malam"
                           value="{{ old('duration', $package->duration) }}">
                </div>

                <div class="form-group">
                    <label>Upload Gambar Baru</label>
                    <input type="file" name="image">
                </div>

            </div>

            <div class="form-group full" style="margin-bottom:24px;">

                <label>Deskripsi</label>

                <textarea name="description"
                          rows="5">{{ old('description', $package->description) }}</textarea>

            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Include</label>

                    <textarea name="includes"
                              rows="5"
                              placeholder="Transport, Hotel, Makan, dll">{{ old('includes', $package->includes) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Exclude</label>

                    <textarea name="excludes"
                              rows="5"
                              placeholder="Tiket pesawat, pengeluaran pribadi, dll">{{ old('excludes', $package->excludes) }}</textarea>
                </div>

            </div>

            <div class="form-group full">

                <label>Itinerary</label>

                <textarea name="itinerary"
                          rows="6"
                          placeholder="Hari 1, Hari 2, dst">{{ old('itinerary', $package->itinerary) }}</textarea>

            </div>

            <button type="submit" class="submit-btn">
                Update Paket Wisata
            </button>

        </form>

    </div>

</div>

@endsection