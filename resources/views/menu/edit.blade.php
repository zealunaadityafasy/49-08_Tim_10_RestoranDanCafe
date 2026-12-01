@extends('layouts.app')

@section('title', 'Edit Menu')
@section('heading', 'Edit Menu')

@section('content')

<div class="form-container">
    <div class="form-header">
        <span class="form-label">MANAJEMEN MENU</span>
        <h1>Edit Menu</h1>
        <p>Perbarui informasi makanan atau minuman.</p>
    </div>

    @if ($errors->any())
        <div class="auth-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('menu.update', $menu->id) }}" method="POST"
          enctype="multipart/form-data" class="supplier-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" required>
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" min="0" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="Main Course" {{ old('kategori', $menu->kategori) == 'Main Course' ? 'selected' : '' }}>Main Course</option>
                <option value="Dessert" {{ old('kategori', $menu->kategori) == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                <option value="Drink" {{ old('kategori', $menu->kategori) == 'Drink' ? 'selected' : '' }}>Drink</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status Halal</label>
            <select name="halal" required>
                <option value="Halal" {{ old('halal', $menu->halal) == 'Halal' ? 'selected' : '' }}>Halal</option>
                <option value="Non Halal" {{ old('halal', $menu->halal) == 'Non Halal' ? 'selected' : '' }}>Non Halal</option>
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Informasi Alergen</label>
            <input type="text" name="alergen" value="{{ old('alergen', $menu->alergen) }}">
        </div>

        @if ($menu->foto)
            <div class="form-group">
                <label>Foto Saat Ini</label>
                <img src="{{ asset('uploads/' . $menu->foto) }}"
                     alt="{{ $menu->nama }}"
                     style="width:150px;border-radius:8px;">
            </div>
        @endif

        <div class="form-group">
            <label>Ganti Foto (Opsional)</label>
            <input type="file" name="foto" accept="image/*">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            <a href="{{ route('menu.index') }}" class="btn-kembali">Kembali</a>
        </div>
    </form>
</div>

@endsection