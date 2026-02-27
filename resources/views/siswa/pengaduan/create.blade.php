@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>Form Pengaduan</h3>
        </div>

        <div class="card-body">
            <a href="/siswa/pengaduan" class="btn-back">← Kembali</a>

            <form action="{{ route('siswa.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

                <div class="form-group">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <button type="submit" class="btn-primary">
                    Kirim Pengaduan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
