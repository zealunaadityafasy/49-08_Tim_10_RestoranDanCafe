@extends('layouts.app')

@section('title', 'Edit Pegawai')
@section('heading', 'Edit Pegawai')

@section('content')

<div class="form-container">

    <div class="form-header">
        <span class="form-label">STAFF MANAGEMENT SYSTEM</span>

        <h1>Edit Pegawai</h1>

        <p>
            Perbarui informasi data pegawai.
        </p>
    </div>

    @if ($errors->any())
        <div style="color: #dc2626; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('pegawai.update', $pegawai->id_pegawai) }}"
        method="POST"
        class="supplier-form">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pegawai</label>

            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama pegawai"
                value="{{ old('nama', $pegawai->nama) }}"
                required>
        </div>

        <div class="form-group">
            <label>Posisi</label>

            <input
                type="text"
                name="posisi"
                placeholder="Masukkan posisi"
                value="{{ old('posisi', $pegawai->posisi) }}"
                required>
        </div>

        <div class="form-group">
            <label>Jabatan Kerja</label>

            <input
                type="text"
                name="jabatan_kerja"
                placeholder="Masukkan jabatan kerja"
                value="{{ old('jabatan_kerja', $pegawai->jabatan_kerja) }}"
                required>
        </div>

        <div class="form-group">
            <label>Kontak</label>

            <input
                type="text"
                name="kontak"
                placeholder="Masukkan nomor kontak"
                value="{{ old('kontak', $pegawai->kontak) }}"
                required>
        </div>

        <div class="form-actions">

            <button
                type="submit"
                class="btn-simpan">
                Simpan Perubahan
            </button>

            <a
                href="{{ route('pegawai.index') }}"
                class="btn-kembali">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
