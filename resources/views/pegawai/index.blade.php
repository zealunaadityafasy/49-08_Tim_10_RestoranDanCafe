@extends('layouts.app')

@section('title', 'Staff')
@section('heading', 'Staff')

@section('content')

    @if (session('status') === 'tambah')
        <div class="success">
            Data pegawai berhasil ditambahkan.
        </div>
    @elseif (session('status') === 'ubah')
        <div class="success">
            Data pegawai berhasil diperbarui.
        </div>
    @elseif (session('status') === 'hapus')
        <div class="success">
            Data pegawai berhasil dihapus.
        </div>
    @endif

    @if ($errors->any())
        <div style="color: #dc2626; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-heading">
        <div>
            <h1>Staff & Pegawai</h1>
            <p class="description">
                Kelola data pegawai restoran dan cafe.
            </p>
        </div>

        <a href="{{ route('pegawai.create') }}"
           class="btn-tambah">
            + Tambah Pegawai
        </a>
    </div>

    {{-- Pencarian dan Filter --}}
    <form method="GET"
          action="{{ route('pegawai.index') }}"
          style="display: flex; flex-wrap: wrap; align-items: center;
                 gap: 12px; margin-bottom: 25px;">

        <div class="header-search" style="width: 290px;">
            <input
                type="text"
                name="q"
                placeholder="Cari nama pegawai..."
                value="{{ $q }}"
            >

            <button type="submit">Cari</button>
        </div>

        <select
            name="posisi"
            style="padding: 10px 14px; border: 1px solid #dce3eb;
                   border-radius: 6px; background: white; color: #34495e;">

            <option value="">Semua posisi</option>

            @foreach ($daftarPosisi as $posisi)
                <option
                    value="{{ $posisi }}"
                    {{ $filter === $posisi ? 'selected' : '' }}>
                    {{ $posisi }}
                </option>
            @endforeach
        </select>

        <button
            type="submit"
            style="padding: 10px 16px; border: none;
                   border-radius: 6px; background: #0786bd;
                   color: white; cursor: pointer;">
            Filter
        </button>

        <a href="{{ route('pegawai.index') }}"
           style="color: #64748b; text-decoration: none;">
            Reset
        </a>
    </form>

    {{-- Tabel Staff --}}
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Jabatan Kerja</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pegawai as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="vendor-name">
                            {{ $data->nama }}
                        </td>

                        <td>{{ $data->posisi }}</td>

                        <td>{{ $data->jabatan_kerja }}</td>

                        <td>{{ $data->kontak }}</td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ route('pegawai.edit', $data->id_pegawai) }}"
                                    class="btn-edit">
                                    Ubah
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('pegawai.destroy', $data->id_pegawai) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus data pegawai ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-hapus">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data pegawai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
