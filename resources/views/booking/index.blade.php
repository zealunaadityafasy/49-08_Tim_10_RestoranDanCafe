
@extends('layouts.app')

@section('title', 'Booking Meja')
@section('heading', 'Booking Meja')
@section('deskripsi', 'Isi data berikut untuk memesan meja atau tempat.')

@section('content')

<div class="booking-page">

    <div class="booking-heading">
        <div>
            <h1>Form Pemesanan</h1>
            <p>Masukkan informasi pelanggan dan jadwal pemesanan.</p>
        </div>

        <a href="{{ route('meja.index') }}" class="booking-back">
            Kembali ke Meja
        </a>
    </div>

    @if ($errors->any())
        <div class="booking-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="booking-card">
        <div class="booking-card-header">
            <h2>Informasi Booking</h2>
            <p>Lengkapi seluruh data berikut.</p>
        </div>

        <form method="POST" action="{{ route('booking.store') }}">
            @csrf

            <div class="booking-grid">
                <div class="booking-field">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama"
                           value="{{ old('nama') }}" required>
                </div>

                <div class="booking-field">
                    <label>Nomor Telepon</label>
                    <input type="tel" name="telepon"
                           value="{{ old('telepon') }}" required>
                </div>

                <div class="booking-field">
                    <label>Pilih Meja</label>
                    <select name="id_meja" required>
                        <option value="">-- Pilih meja --</option>
                        @foreach ($daftarMeja as $m)
                            <option value="{{ $m->id_meja }}"
                                {{ (int) old('id_meja', $mejaDipilih) === (int) $m->id_meja ? 'selected' : '' }}>
                                Meja {{ $m->nomor_meja }} - {{ $m->nama_area }}
                                ({{ $m->kapasitas }} orang)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="booking-field">
                    <label>Tanggal Booking</label>
                    <input type="date" name="tanggal"
                           min="{{ now()->format('Y-m-d') }}"
                           value="{{ old('tanggal', now()->format('Y-m-d')) }}" required>
                </div>

                <div class="booking-field">
                    <label>Jam Mulai</label>
                    <input type="time" name="mulai"
                           value="{{ old('mulai') }}" required>
                </div>

                <div class="booking-field">
                    <label>Jam Selesai</label>
                    <input type="time" name="selesai"
                           value="{{ old('selesai') }}" required>
                </div>

                <div class="booking-field">
                    <label>Jumlah Orang</label>
                    <input type="number" name="jumlah" min="1"
                           value="{{ old('jumlah', 1) }}" required>
                </div>
            </div>

            <div class="booking-actions">
                <button type="submit" class="booking-submit">
                    Booking Sekarang
                </button>
                <a href="{{ route('meja.index') }}" class="booking-cancel">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <div class="booking-list-heading">
        <div>
            <h2>Daftar Booking</h2>
            <p>Informasi seluruh pemesanan meja.</p>
        </div>
    </div>

    <div class="booking-table-card">
        <div class="booking-table-wrapper">
            <table class="booking-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Meja</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Orang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $row)
                        <tr>
                            <td>{{ $row->nama_pelanggan }}</td>
                            <td>{{ $row->no_telepon }}</td>
                            <td>{{ $row->nomor_meja }} ({{ $row->nama_area }})</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ substr($row->jam_mulai, 0, 5) }} - {{ substr($row->jam_selesai, 0, 5) }}</td>
                            <td>{{ $row->jumlah_orang }}</td>
                            <td>{{ ucfirst($row->status) }}</td>
                            <td>
                                @if ($row->status === 'aktif')
                                    <form method="POST" action="{{ route('booking.batal') }}"
                                          onsubmit="return confirm('Batalkan booking ini?')">
                                        @csrf
                                        <input type="hidden" name="id_reservasi"
                                               value="{{ $row->id_reservasi }}">
                                        <button type="submit" class="booking-delete">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Belum ada booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
