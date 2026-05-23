@extends('layouts.admin')

@section('content')

<div class="form-page">

    <div class="form-header">

        <div>
            <h1>Tambah Gallery</h1>
            <p>Upload gallery baru</p>
        </div>

        <a href="{{ route('admin.galleries.index') }}"
           class="back-btn">

            ← Kembali

        </a>

    </div>

    <div class="form-card">

        <form action="{{ route('admin.galleries.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Judul</label>

                    <input type="text"
                           name="title"
                           required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>

                    <select name="category">

                        <option value="Travel">
                            Travel
                        </option>

                        <option value="Rental">
                            Rental
                        </option>

                        <option value="Tour">
                            Tour
                        </option>

                    </select>
                </div>

            </div>

            <div class="form-group full">

                <label>Deskripsi</label>

                <textarea name="description"
                          rows="5"></textarea>

            </div>

            <div class="form-group full"
                 style="margin-top:20px;">

                <label>Upload Gambar</label>

                <input type="file"
                       name="image"
                       required>

            </div>

            <button type="submit"
                    class="submit-btn">

                Simpan Gallery

            </button>

        </form>

    </div>

</div>

@endsection