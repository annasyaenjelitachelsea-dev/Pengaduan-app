<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengaduan</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background:#e8f0dc; font-family: Arial, sans-serif;">

<div style="max-width:900px; margin:40px auto; background:#fff; padding:30px; border-radius:12px;">

    <h2>✏️ Edit Pengaduan</h2>

    <a href="/siswa/pengaduan" style="text-decoration:none; color:#2f5d3a;">← Kembali</a>
    <hr><br>

    <form action="/siswa/pengaduan/{{ $pengaduan->id }}/update" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Judul</label><br>
        <input type="text" name="judul" value="{{ $pengaduan->judul }}" required
               style="width:100%; padding:10px; margin-bottom:15px;"><br>

        <label>Kategori</label><br>
        <input type="text" name="kategori" value="{{ $pengaduan->kategori }}" required
               style="width:100%; padding:10px; margin-bottom:15px;"><br>

        <label>Lokasi</label><br>
        <input type="text" name="lokasi" value="{{ $pengaduan->lokasi }}" required
               style="width:100%; padding:10px; margin-bottom:15px;"><br>

        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="4"
                  style="width:100%; padding:10px; margin-bottom:15px;">{{ $pengaduan->deskripsi }}</textarea>

        <label>Foto (opsional)</label><br>
        <input type="file" name="foto"><br><br>

        @if($pengaduan->foto)
            <img src="{{ asset('uploads/'.$pengaduan->foto) }}" width="120"
                 style="border-radius:10px; margin-bottom:15px;">
        @endif

        <br>
        <button type="submit"
                style="background:#4f6f52; color:white; padding:10px 20px; border:none; border-radius:8px;">
            Simpan Perubahan
        </button>
    </form>

</div>

</body>
</html>
