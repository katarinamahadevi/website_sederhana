@extends('layouts.app')

@section('title', 'Tentang Kami - Website Sederhana')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-5">
                <h1 class="fw-bold">Tentang Website Ini</h1>
                <p class="lead text-muted">Informasi lengkap mengenai website sederhana ini</p>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Deskripsi Website</h3>
                    <p class="card-text">
                        Website ini adalah contoh aplikasi web sederhana yang dibuat menggunakan framework Laravel. 
                        Website ini menampilkan penggunaan dasar Laravel dalam membangun aplikasi web dengan 
                        fitur-fitur seperti routing, controller, model, view, dan database integration.
                    </p>

                    <h4 class="mt-4">Fitur-fitur:</h4>
                    <ul>
                        <li>Halaman beranda dengan informasi umum</li>
                        <li>Sistem blog sederhana dengan CRUD operations</li>
                        <li>Form kontak dengan validasi</li>
                        <li>Admin panel untuk mengelola blog posts</li>
                        <li>Responsive design menggunakan Bootstrap</li>
                        <li>Database integration dengan MySQL</li>
                    </ul>

                    <h4 class="mt-4">Teknologi yang Digunakan:</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Backend:</strong> Laravel 10+</li>
                                <li><strong>Database:</strong> MySQL</li>
                                <li><strong>Frontend:</strong> HTML5, CSS3</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul>
                                <li><strong>Framework CSS:</strong> Bootstrap 5</li>
                                <li><strong>Server:</strong> Apache (Laragon)</li>
                                <li><strong>PHP:</strong> PHP 8+</li>
                            </ul>
                        </div>
                    </div>

                    <h4 class="mt-4">Struktur Aplikasi:</h4>
                    <p>
                        Aplikasi ini mengikuti pola MVC (Model-View-Controller) yang merupakan standar 
                        dalam Laravel. Setiap bagian memiliki tanggung jawab yang jelas untuk memudahkan 
                        maintenance dan pengembangan lebih lanjut.
                    </p>

                    <div class="mt-4">
                        <a href="{{ route('home') }}" class="btn btn-primary me-2">Kembali ke Beranda</a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection