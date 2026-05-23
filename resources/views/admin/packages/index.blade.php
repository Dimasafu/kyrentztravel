@extends('layouts.admin')

@section('content')

<div class="page-header">

    <div>
        <h1 class="page-title">Travel & Tour</h1>
        <p class="page-subtitle">
            Kelola paket wisata Kyrentz Travel
        </p>
    </div>

    <a href="{{ route('admin.packages.create') }}" class="add-btn">
        + Tambah Package
    </a>

</div>

<div class="table-card">

    <table class="modern-table">

        <thead>
            <tr>
                <th>Package</th>
                <th>Harga</th>
                <th>Durasi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($packages as $package)

                <tr>

                    <td>
                        <div class="car-info">

                            <img src="{{ asset('storage/'.$package->image) }}">

                            <div>
                                <h4>{{ $package->title }}</h4>
                                <span>{{ Str::limit($package->description,50) }}</span>
                            </div>

                        </div>
                    </td>

                    <td>
                        Rp {{ number_format($package->price) }}
                    </td>

                    <td>
                        {{ $package->duration }}
                    </td>

                    <td>

                        <div class="action-buttons">

                            <a 
                                href="{{ route('admin.packages.edit',$package->id) }}"
                                class="edit-btn"
                            >
                                Edit
                            </a>

                            <form 
                                action="{{ route('admin.packages.destroy',$package->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="delete-btn">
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

                            <h3>Belum ada package</h3>

                            <p>
                                Tambahkan package pertama
                            </p>

                        </div>

                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection