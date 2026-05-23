@extends('layouts.admin')

@section('content')

<div class="form-page">

    <div class="form-header">

        <div>
            <h1>Tambah Testimonial</h1>
            <p>Tambahkan review customer baru</p>
        </div>

        <a href="{{ route('admin.testimonials.index') }}"
            class="back-btn">

            ← Kembali
        </a>

    </div>

    <form action="{{ route('admin.testimonials.store') }}"
        method="POST"
        class="form-card">

        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Customer</label>

                <input type="text"
                    name="name"
                    required>
            </div>

            <div class="form-group">
                <label>Rating</label>

                <select name="rating" required>
                    <option value="">Pilih Rating</option>
                    <option value="5">⭐ 5</option>
                    <option value="4">⭐ 4</option>
                    <option value="3">⭐ 3</option>
                    <option value="2">⭐ 2</option>
                    <option value="1">⭐ 1</option>
                </select>
            </div>

        </div>

        <div class="form-group full">
            <label>Review</label>

            <textarea name="message"
                rows="6"
                required></textarea>
        </div>

        <button type="submit" class="submit-btn">
            Simpan Testimonial
        </button>

    </form>

</div>

@endsection