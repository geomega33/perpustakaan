@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Kembalikan Buku</h1>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Konfirmasi Pengembalian</h5>
        <p>Apakah Anda yakin ingin mengembalikan buku ini?</p>
        
        <div class="table-responsive mb-4">
            <table class="table table-bordered">
                <tr>
                    <th width="150">ID Peminjaman</th>
                    <td>{{ $peminjaman->id }}</td>
                </tr>
                <tr>
                    <th>Anggota</th>
                    <td>{{ $peminjaman->anggota->nama }} ({{ $peminjaman->anggota->nim }})</td>
                </tr>
                <tr>
                    <th>Buku</th>
                    <td>{{ $peminjaman->buku->judul }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <td>{{ $peminjaman->tanggal_pinjam }}</td>
                </tr>
                <tr>
                    <th>Tanggal Jatuh Tempo</th>
                    <td>{{ $peminjaman->tanggal_jatuh_tempo }}</td>
                </tr>
                <tr>
                    <th>Tanggal Kembali</th>
                    <td>{{ now()->toDateString() }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if(now()->toDateString() > $peminjaman->tanggal_jatuh_tempo)
                            <span class="badge bg-danger">Terlambat</span>
                        @else
                            <span class="badge bg-success">Tepat Waktu</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
        
        <form action="{{ route('peminjaman.kembalikan', $peminjaman->id) }}" method="POST">
            @csrf
            <div class="d-flex justify-content-end">
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Kembalikan Buku</button>
            </div>
        </form>
    </div>
</div>
@endsection