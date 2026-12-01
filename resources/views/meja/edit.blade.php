
@extends('layouts.app')

@section('title', 'Edit Meja')
@section('heading', 'Edit Meja')
@section('deskripsi', 'Ubah informasi meja restoran.')

@section('content')

<div class="form-container meja-form-container">

    <div class="form-header">
        <span class="form-label">MANAJEMEN RESTORAN</span>
        <h1>Edit Meja {{ $meja->nomor_meja }}</h1>
        <p>Perbarui informasi meja di bawah ini.</p>
    </div>

    @if ($errors->any())
        <div class="success" style="background:#fee2e2;color:#b91c1c;">
            <ul style="padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('meja.update', $meja->id_meja) }}"
          class="supplier-form">

        @csrf

        <div class="form-group">
            <label for="nomor_meja">Nomor Meja</label>
            <input
                type="number"
                id="nomor_meja"
                name="nomor_meja"
                min="1"
                value="{{ old('nomor_meja', $meja->nomor_meja) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="id_area">Area Meja</label>
            <select name="id_area" id="id_area" required>
                @foreach ($daftarArea as $idArea => $nama)
                    <option
                        value="{{ $idArea }}"
                        {{ (int) old('id_area', $meja->id_area) === (int) $idArea ? 'selected' : '' }}
                    >
                        {{ $nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="kapasitas">Kapasitas (Orang)</label>
            <input
                type="number"
                id="kapasitas"
                name="kapasitas"
                min="1"
                value="{{ old('kapasitas', $meja->kapasitas) }}"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-simpan">
                Simpan Perubahan
            </button>

            <a href="{{ route('meja.index') }}" class="btn-kembali">
                Batal
            </a>
        </div>
    </form>

    <div class="hapus-meja">
        <form id="form-hapus"
              method="POST"
              action="{{ route('meja.hapus', $meja->id_meja) }}"
              onsubmit="return confirm('Hapus meja ini? Data yang dihapus tidak bisa dikembalikan.')">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn-hapus-meja">
                Hapus Meja
            </button>
        </form>
    </div>

</div>

@endsection
