@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h3>🏫 APLIKASI PENGADUAN SARANA SEKOLAH</h3>
                </div>
                <div class="card-body text-center">
                    <p class="lead">Laporkan kerusakan atau masalah sarana sekolah dengan mudah</p>
                    <a href="{{ route('complaint.create') }}" class="btn btn-success btn-lg mx-3">
                        📝 Buat Pengaduan
                    </a>
                    <a href="{{ route('admin.login') }}" class="btn btn-info btn-lg mx-3">
                        👤 Login Admin
                    </a>
                </div>
            </div>
            
            <div class="alert alert-info mt-4">
                <strong>ℹ️ Info:</strong> Aplikasi ini memudahkan siswa melaporkan masalah sarana sekolah seperti kerusakan fasilitas, peralatan, atau prasarana.
            </div>
        </div>
    </div>
</div>
@endsection