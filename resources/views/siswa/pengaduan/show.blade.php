<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="container-card">

<div class="back-wrapper">
    <button onclick="history.back()" class="btn-back">
        ← Kembali
    </button>
</div>

    <div class="detail-card">
    <div class="detail-row">
        <div class="label">Judul</div>
        <div class="value">{{ $pengaduan->judul }}</div>
    </div>

    <div class="detail-row">
        <div class="label">Kategori</div>
        <div class="value">{{ $pengaduan->kategori }}</div>
    </div>

    <div class="detail-row">
        <div class="label">Lokasi</div>
        <div class="value">{{ $pengaduan->lokasi }}</div>
    </div>

    <div class="detail-row">
        <div class="label">Deskripsi</div>
        <div class="value">{{ $pengaduan->deskripsi }}</div>
    </div>

    <div class="detail-row">
        <div class="label">Status</div>
        <div class="value">
            <span class="status-badge {{ $pengaduan->status }}">
                {{ ucfirst($pengaduan->status) }}
            </span>
        </div>
    </div>

    <div class="detail-row">
        <div class="label">Tanggapan Admin</div>
        <div class="value">
            {{ $pengaduan->tanggapan_admin ?? 'Belum ada tanggapan' }}
        </div>
    </div>

    <div class="detail-row">
        <div class="label">Foto</div>
        <div class="value">
            @if ($pengaduan->foto)
                <img src="{{ asset('uploads/'.$pengaduan->foto) }}" class="detail-img">
            @else
                <span class="text-muted">Tidak ada foto</span>
            @endif
        </div>
    </div>
</div>
</div>

</body>
</html>
