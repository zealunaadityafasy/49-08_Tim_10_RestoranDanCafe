@extends('layouts.app')

@section('title', 'Daftar Menu')
@section('heading', 'Manajemen Menu')

@section('content')

<style>
    .menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .menu-header p {
        color: #718096;
        margin-top: 5px;
    }

    .menu-add {
        background: #168bc1;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
    }

    .menu-category {
        color: #142b4a;
        margin: 25px 0 15px;
        font-size: 20px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 20px;
    }

    .menu-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .menu-photo {
        width: 100%;
        height: 165px;
        object-fit: cover;
        display: block;
        background: #edf2f7;
    }

    .menu-no-photo {
        height: 165px;
        display: grid;
        place-items: center;
        background: #edf2f7;
        font-size: 42px;
    }

    .menu-info {
        padding: 16px;
    }

    .menu-info h3 {
        color: #142b4a;
        margin: 0 0 8px;
    }

    .menu-price {
        color: #0786bd;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .menu-description {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .menu-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .menu-halal {
        background: #dcfce7;
        color: #166534;
    }

    .menu-non {
        background: #fee2e2;
        color: #991b1b;
    }

    .menu-allergen {
        color: #64748b;
        font-size: 12px;
        margin-top: 9px;
    }

    .menu-actions {
        display: flex;
        gap: 8px;
        margin-top: 15px;
    }

    .menu-edit, .menu-delete {
        flex: 1;
        padding: 9px;
        border: none;
        border-radius: 6px;
        text-align: center;
        text-decoration: none;
        color: white;
        font-size: 13px;
        cursor: pointer;
    }

    .menu-edit {
        background: #168bc1;
    }

    .menu-delete {
        background: #dc4545;
    }

    .menu-success {
        background: #dcfce7;
        color: #166534;
        padding: 12px 16px;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .menu-empty {
        background: white;
        border: 1px solid #e2e8f0;
        padding: 35px;
        text-align: center;
        border-radius: 10px;
        color: #64748b;
    }
</style>

<div class="menu-header">
    <div>
        <h2>Daftar Menu Restoran</h2>
        <p>Kelola makanan dan minuman restoran.</p>
    </div>

    <a href="{{ route('menu.create') }}" class="menu-add">
        + Tambah Menu
    </a>
</div>

@if (session('sukses'))
    <div class="menu-success" id="menu-success">
        {{ session('sukses') }}
    </div>
@endif

@php
    $adaMenu = collect($data)->flatten()->isNotEmpty();
@endphp

@if (!$adaMenu)
    <div class="menu-empty">
        <h3>Belum ada menu tersedia</h3>
        <p>Silakan tambahkan menu terlebih dahulu.</p>
    </div>
@endif

@foreach ($data as $kategori => $items)

    <h3 class="menu-category">{{ $kategori }}</h3>

    <div class="menu-grid">

        @foreach ($items as $m)
            <div class="menu-card">

                @if ($m->foto)
                    <img class="menu-photo"
                         src="{{ asset('uploads/' . $m->foto) }}"
                         alt="{{ $m->nama }}">
                @else
                    <div class="menu-no-photo">🍽️</div>
                @endif

                <div class="menu-info">

                    <h3>{{ $m->nama }}</h3>

                    <div class="menu-price">
                        Rp {{ number_format($m->harga, 0, ',', '.') }}
                    </div>

                    @if ($m->deskripsi)
                        <p class="menu-description">{{ $m->deskripsi }}</p>
                    @endif

                    <span class="menu-badge {{ $m->halal === 'Halal' ? 'menu-halal' : 'menu-non' }}">
                        {{ $m->halal }}
                    </span>

                    @if ($m->alergen)
                        <div class="menu-allergen">
                            Alergen: {{ $m->alergen }}
                        </div>
                    @endif

                    <div class="menu-actions">
                        <a href="{{ route('menu.edit', $m->id) }}"
                           class="menu-edit">Edit</a>

                        <form action="{{ route('menu.destroy', $m->id) }}"
                              method="POST"
                              style="flex:1;"
                              onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="menu-delete" style="width:100%">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach

    </div>

@endforeach

<script>
    setTimeout(function () {
        const pesan = document.getElementById('menu-success');
        if (pesan) pesan.style.display = 'none';
    }, 3000);
</script>

@endsection