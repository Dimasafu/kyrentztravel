@extends('layouts.admin')

@section('content')

<div class="form-page">

    <div class="form-header">

        <div>
            <h1>Edit Testimonial</h1>
            <p>Update review customer</p>
        </div>

        <a href="{{ route('admin.testimonials.index') }}"
            class="back-btn">

            ← Kembali
        </a>

    </div>

    <form action="{{ route('admin.testimonials.update', $testimonial->id) }}"
        method="POST"
        class="form-card">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label>Nama Customer</label>

                <input type="text"
                    name="name"
                    value="{{ $testimonial->name }}"
                    required>
            </div>

            <div class="form-group">
                <label>Rating</label>

                <select name="rating" required>

                    <option value="5" {{ $testimonial->rating == 5 ? 'selected' : '' }}>
                        ⭐ 5
                    </option>

                    <option value="4" {{ $testimonial->rating == 4 ? 'selected' : '' }}>
                        ⭐ 4
                    </option>

                    <option value="3" {{ $testimonial->rating == 3 ? 'selected' : '' }}>
                        ⭐ 3
                    </option>

                    <option value="2" {{ $testimonial->rating == 2 ? 'selected' : '' }}>
                        ⭐ 2
                    </option>

                    <option value="1" {{ $testimonial->rating == 1 ? 'selected' : '' }}>
                        ⭐ 1
                    </option>

                </select>
            </div>

        </div>

        <div class="form-group full">

            <label>Review</label>

            <textarea name="message"
                rows="6"
                required>{{ $testimonial->message }}</textarea>

        </div>

        <button type="submit" class="submit-btn">
            Update Testimonial
        </button>

    </form>

</div>

@endsection