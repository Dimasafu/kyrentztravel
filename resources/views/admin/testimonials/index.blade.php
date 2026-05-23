@extends('layouts.admin')

@section('content')

<div class="page-header">

    <div>
        <h1 class="page-title">Testimonials</h1>
        <p class="page-subtitle">
            Kelola review customer Kyrentz Travel
        </p>
    </div>

    <a href="{{ route('admin.testimonials.create') }}" class="add-btn">
        + Tambah Review
    </a>

</div>

<div class="table-card">

    <table class="modern-table">

        <thead>
            <tr>
                <th>Customer</th>
                <th>Review</th>
                <th>Rating</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($testimonials as $testimonial)

            <tr>

                <td>
                    <strong>{{ $testimonial->name }}</strong>
                </td>

                <td style="max-width:350px;">
                    {{ Str::limit($testimonial->message, 80) }}
                </td>

                <td>
                    ⭐ {{ $testimonial->rating }}/5
                </td>

                <td>
                    {{ $testimonial->created_at->format('d M Y') }}
                </td>

                <td>

                    <div class="action-buttons">

                        <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}"
                            class="edit-btn">
                            Edit
                        </a>

                        <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="delete-btn"
                                onclick="return confirm('Hapus testimonial ini?')">

                                Hapus
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="5">

                    <div class="empty-state">
                        <h3>Belum ada testimonial</h3>
                        <p>Tambahkan review customer pertama.</p>
                    </div>

                </td>
            </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection