@extends('layouts.admin')

@section('content')

<div class="form-page">

    <div class="form-header">

        <div>
            <h1>Tambah Package</h1>
            <p>Buat package travel baru</p>
        </div>

        <a href="{{ route('admin.packages.index') }}" class="back-btn">
            ← Kembali
        </a>

    </div>

    <div class="form-card">

        <form 
            action="{{ route('admin.packages.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label>Nama Package</label>

                    <input 
                        type="text"
                        name="title"
                    >
                </div>

                <div class="form-group">
                    <label>Harga</label>

                    <input 
                        type="number"
                        name="price"
                    >
                </div>

                <div class="form-group">
                    <label>Durasi</label>

                    <input 
                        type="text"
                        name="duration"
                        placeholder="3 Hari 2 Malam"
                    >
                </div>

                <div class="form-group full">
                    <label>Deskripsi</label>

                    <textarea 
                        rows="6"
                        name="description"
                    ></textarea>
                </div>

                <div class="form-group full">
                    <label>Upload Gambar</label>

                    <input 
                        type="file"
                        name="image"
                    >
                </div>

            </div>

            <button class="submit-btn">
                Simpan Package
            </button>

        </form>

    </div>

</div>

@endsection