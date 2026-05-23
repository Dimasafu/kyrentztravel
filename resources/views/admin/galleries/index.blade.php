@extends('layouts.admin')

@section('content')

<div class="page-header">

    <div>
        <h1 class="page-title">Gallery</h1>
        <p class="page-subtitle">
            Kelola gallery dan blog Kyrentz Travel
        </p>
    </div>

    <a href="{{ route('admin.galleries.create') }}" class="add-btn">
        + Tambah Gallery
    </a>

</div>

<div class="table-card">

    <table class="modern-table">

        <thead>
            <tr>
                <th>Gallery</th>
                <th>Category</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($galleries as $gallery)

                <tr>

                    <td>

                        <div class="car-info">

                            <img src="{{ asset('storage/' . $gallery->image) }}">

                            <div>
                                <h4>{{ $gallery->title }}</h4>
                                <span>
                                    {{ Str::limit($gallery->description, 40) }}
                                </span>
                            </div>

                        </div>

                    </td>

                    <td>
                        {{ $gallery->category }}
                    </td>

                    <td>
                        {{ $gallery->created_at->format('d M Y') }}
                    </td>

                    <td>

                        <div class="action-buttons">

                            <a href="{{ route('admin.galleries.edit', $gallery->id) }}"
                               class="edit-btn">
                                Edit
                            </a>

                            <form action="{{ route('admin.galleries.destroy', $gallery->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="delete-btn">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4">

                        <div class="empty-state">
                            <h3>Belum ada gallery</h3>
                            <p>Tambahkan gallery pertama</p>
                        </div>

                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection