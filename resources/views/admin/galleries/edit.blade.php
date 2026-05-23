@extends('layouts.admin')

@section('content')

<div class="form-page">

    <div class="form-header">

        <div>
            <h1>Edit Gallery</h1>
            <p>Update gallery Kyrentz Travel</p>
        </div>

        <a href="{{ route('admin.galleries.index') }}"
           class="back-btn">

            ← Kembali

        </a>

    </div>

    <div class="form-card">

        <form action="{{ route('admin.galleries.update', $gallery->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">

                    <label>Judul</label>

                    <input type="text"
                           name="title"
                           value="{{ $gallery->title }}"
                           required>

                </div>

                <div class="form-group">

                    <label>Kategori</label>

                    <select name="category">

                        <option value="Travel"
                            {{ $gallery->category == 'Travel' ? 'selected' : '' }}>
                            Travel
                        </option>

                        <option value="Rental"
                            {{ $gallery->category == 'Rental' ? 'selected' : '' }}>
                            Rental
                        </option>

                        <option value="Tour"
                            {{ $gallery->category == 'Tour' ? 'selected' : '' }}>
                            Tour
                        </option>

                    </select>

                </div>

            </div>

            <div class="form-group full">

                <label>Deskripsi</label>

                <textarea name="description"
                          rows="5">{{ $gallery->description }}</textarea>

            </div>

            <div class="form-group full"
                 style="margin-top:20px;">

                <label>Ganti Gambar</label>

                <input type="file" name="image">

            </div>

            <button type="submit"
                    class="submit-btn">

                Update Gallery

            </button>

        </form>

    </div>

</div>

@endsection