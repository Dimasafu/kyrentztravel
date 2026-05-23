@extends('layouts.admin')

@section('content')

<div class="page-header">

    <div>
        <h1 class="page-title">Rent Car Management</h1>
        <p class="page-subtitle">
            Kelola data mobil rental Kyrentz Travel
        </p>
    </div>

    <a href="{{ route('admin.cars.create') }}" class="add-btn">
        + Tambah Mobil
    </a>

</div>

<div class="table-card">

    <table class="modern-table">

        <thead>
            <tr>
                <th>Mobil</th>
                <th>Harga</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Tanggal Rental</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($cars as $car)

                <tr>

                    <td>
                        <div class="car-info">

                            <img src="{{ asset('storage/' . $car->image) }}" alt="">

                            <div>
                                <h4>{{ $car->name }}</h4>
                                <span>
                                    {{ Str::limit($car->description, 50) }}
                                </span>
                            </div>

                        </div>
                    </td>

                    <td>
                        Rp {{ number_format($car->price) }}
                    </td>

                    <td>
                        {{ $car->capacity }} Orang
                    </td>

                    <td>

                        @if($car->status == 'available')

                            <span class="badge success">
                                Available
                            </span>

                        @elseif($car->status == 'booked')

                            <span class="badge warning">
                                Booked
                            </span>

                        @else

                            <span class="badge danger">
                                Maintenance
                            </span>

                        @endif

                    </td>

                    <td>

                        @if($car->start_date)

                            {{ $car->start_date }}
                            <br>
                            s/d
                            <br>
                            {{ $car->end_date }}

                        @else

                            -

                        @endif

                    </td>

                    <td>

                        <div class="action-buttons">

                            <a href="{{ route('admin.cars.edit', $car->id) }}"
                                class="edit-btn">
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.cars.destroy', $car->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="delete-btn"
                                    onclick="return confirm('Hapus mobil ini?')">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6">

                        <div class="empty-state">

                            <h3>Belum ada mobil</h3>

                            <p>
                                Tambahkan mobil pertama untuk mulai rental mobil.
                            </p>

                        </div>

                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection