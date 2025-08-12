@extends('layouts.app')

@section('title', 'Beranda - Website Sederhana')

@section('content')
<!-- Hero Section -->
<section class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-4">Selamat Datang di Website Sederhana</h1>
        <p class="lead mb-4">Website ini dibuat menggunakan Laravel, HTML, CSS, dan MySQL</p>
        <a href="{{ route('about') }}" class="btn btn-light btn-lg me-3">Pelajari Lebih Lanjut</a>
        <a href="{{ route('blog') }}" class="btn btn-outline-light btn-lg">Lihat Blog</a>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="fw-bold">Fitur Website</h2>
                <p class="text-muted">Beberapa fitur yang tersedia di website ini</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-home fs-4"></i>
                        </div>
                        <h5 class="card-title">Homepage</h5>
                        <p class="card-text">Halaman utama yang menampilkan informasi umum website</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="bg-success text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-blog fs-4"></i>
                        </div>
                        <h5 class="card-title">Blog</h5>
                        <p class="card-text">Sistem blog sederhana untuk berbagi artikel dan informasi</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="bg-warning text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-envelope fs-4"></i>
                        </div>
                        <h5 class="card-title">Kontak</h5>
                        <p class="card-text">Form kontak untuk berkomunikasi dengan administrator</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-4">Teknologi yang Digunakan</h2>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <strong>Laravel:</strong> Framework PHP untuk backend
                    </li>
                    <li class="mb-2">
                        <strong>MySQL:</strong> Database untuk menyimpan data
                    </li>
                    <li class="mb-2">
                        <strong>Bootstrap:</strong> Framework CSS untuk styling
                    </li>
                    <li class="mb-2">
                        <strong>Laragon:</strong> Local development environment
                    </li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-primary">Selengkapnya</a>
            </div>
            <div class="col-md-6 text-center">
                <div class="bg-primary text-white rounded p-5">
                    <h3>Website Sederhana</h3>
                    <p>Dibuat dengan ❤️ menggunakan Laravel</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection