@extends('layouts.app')

@section('title', 'Tambah Menu')
@section('heading', 'Tambah Menu')

@section('content')

<div class="form-container">
    <div class="form-header">
        <span class="form-label">MANAJEMEN MENU</span>
        <h1>Tambah Menu</h1>
        <p>Masukkan informasi makanan atau minuman baru.</p>
    </div>

    @if ($errors->any())
        <div class="auth-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('menu.store') }}" method="POST"
          enctype="multipart/form-data" class="supplier-form">
        @csrf

        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama" value="{{ old('nama') }}" required>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ old('harga') }}" min="0" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Main Course">Main Course</option>
                <option value="Dessert">Dessert</option>
                <option value="Drink">Drink</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status Halal</label>
            <select name="halal" required>
                <option value="Halal">Halal</option>
                <option value="Non Halal">Non Halal</option>
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group">
            <label>Informasi Alergen</label>
            <input type="text" name="alergen" value="{{ old('alergen', 'Tidak') }}">
        </div>

        <div class="form-group">
            <label>Foto Menu (Opsional)</label>
            <input type="file" name="foto" accept="image/*">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">Simpan Menu</button>
            <a href="{{ route('menu.index') }}" class="btn-kembali">Kembali</a>
        </div>
    </form>
</div>

@endsection