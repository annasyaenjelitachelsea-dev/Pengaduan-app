<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan</title>
    <style>
        body {
            background: #dfe6d5;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }
        .back {
            text-decoration: none;
            color: #3f5d44;
            font-weight: 600;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: start;
        }
        .info p {
            margin: 10px 0;
        }
        .label {
            font-weight: 600;
            width: 120px;
            display: inline-block;
        }
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            color: #fff;
        }
        .diproses { background: #f0ad4e; }
        .menunggu { background: #6c757d; }
        .selesai { background: #28a745; }
        .ditolak { background: #dc3545; }

        .foto img {
            width: 100%;
            border-radius: 12px;
            object-fit: cover;
            max-height: 320px;
        }
        .form-group {
            margin-top: 20px;
        }
        select, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-top: 6px;
        }
        button {
            margin-top: 15px;
            background: #3f5d44;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
        }
        .success {
            background: #e6f4ea;
            color: #2e7d32;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="/admin/pengaduan" class="back">← Kembali</a>

    <h2>Admin - Detail Pengaduan</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="grid">
        {{-- KIRI --}}
        <div class="info">
            <p><span class="label">Nama Siswa</span>: {{ $pengaduan->user->name }}</p>
            <p><span class="label">Judul</span>: {{ $pengaduan->judul }}</p>
            <p>
                <span class="label">Status</span>:
                <span class="badge {{ $pengaduan->status }}">
                    {{ ucfirst($pengaduan->status) }}
                </span>
            </p>
            <p><span class="label">Deskripsi</span>:<br>{{ $pengaduan->deskripsi }}</p>

           <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan->id) }}">
    @csrf

    <div class="form-group">
        <label>Status</label>
        <select name="status">
            <option value="menunggu" {{ $pengaduan->status=='menunggu'?'selected':'' }}>Menunggu</option>
            <option value="diproses" {{ $pengaduan->status=='diproses'?'selected':'' }}>Diproses</option>
            <option value="selesai" {{ $pengaduan->status=='selesai'?'selected':'' }}>Selesai</option>
            <option value="ditolak" {{ $pengaduan->status=='ditolak'?'selected':'' }}>Ditolak</option>
        </select>
    </div>

    <div class="form-group">
        <label>Tanggapan Admin</label>
        <textarea name="tanggapan_admin" rows="4">{{ $pengaduan->tanggapan_admin }}</textarea>
    </div>

    <button type="submit">Simpan</button>
</form>

        </div>

        {{-- KANAN --}}
        <div class="foto">
            @if($pengaduan->foto)
                <img src="{{ asset('uploads/'.$pengaduan->foto) }}">
            @else
                <p>Tidak ada foto</p>
            @endif
        </div>
    </div>
</div>

</body>
</html>
