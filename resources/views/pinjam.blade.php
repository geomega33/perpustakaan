<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pinjaman</title>
</head>
<body>

<h2>Daftar Pinjaman Anggota</h2>

<p><strong>Nama:</strong> {{ $anggota->nama }}</p>

<table border="1" cellpadding="8">
    <tr>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Jatuh Tempo</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
    </tr>

    @forelse($pinjaman as $buku)
    <tr>
        <td>{{ $buku->judul }}</td>
        <td>{{ $buku->pivot->tanggal_pinjam }}</td>
        <td>{{ $buku->pivot->tanggal_jatuh_tempo }}</td>
        <td>{{ $buku->pivot->tanggal_kembali ?? '-' }}</td>
        <td>{{ $buku->pivot->status }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="5">Belum ada pinjaman</td>
    </tr>
    @endforelse
</table>

</body>
</html>
