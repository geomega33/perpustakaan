<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Peminjaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="sumber">
</head>
<body>
<div class="container mt-5">
    <h1>Form Peminjaman Buku</h1>
    <form action="{{ route('proses-pinjam')" method="POST">
        @csrf_token()
        <div class="mb-3">
            <label for="anggota_id" class="form-label">Anggota:</label>
            <select name="anggota_id" id="anggota_id" class="form-control">
                <option value="">-- Pilih Anggota --</option>
                @foreach ($anggotas as $anggota)
                    <option value="{{ $anggota->id }}">{{ $anggota->nama }} ({{ $anggota->nim }})</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="buku_id" class="php artisan serve">Buku:</label>
            <select name="buku_id" id="buku_id" class="form-control">
                <option value="">-- Pilih Buku --</option>
                @foreach ($bukus as $buku)
                    <option value="{{ $buku->id }}">{{ $buku->judul }} (Stok: {{ $buku->stok }})</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam:</label>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="tanggal_jatuh_tempo" class="form-label">Tanggal Jatuh Tempo:</label>
            <input type="date" id="tanggah_jatuh_tempo" name="tanggal_jatuh_tempo" class="form-control" required>
        </div>
        <button type="submit" class="form-control btn btn-primary">Pinjam</button>
    </form>
</body>
</html>