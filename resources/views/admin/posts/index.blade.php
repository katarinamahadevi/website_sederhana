@extends('layouts.app')

@section('title', 'Admin - Kelola Posts')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold">Kelola Posts</h1>
                <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                    + Tambah Post Baru
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($posts->count() > 0)
                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($posts as $post)
                                    <tr>
                                        <td>
                                            <div>
                                                <h6 class="mb-1">{{ $post->title }}</h6>
                                                <small class="text-muted">
                                                    {{ Str::limit($post->content, 50) }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>{{ $post->author }}</td>
                                        <td>
                                            <small>
                                                {{ $post->created_at->format('d/m/Y') }}<br>
                                                <span class="text-muted">{{ $post->created_at->format('H:i') }}</span>
                                            </small>
                                        </td>
                                        <td>
                                            <a href="{{ route('blog.show', $post) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               target="_blank">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <h5>Belum Ada Post</h5>
                        <p class="text-muted">Mulai membuat post pertama Anda</p>
                        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                            Buat Post Pertama
                        </a>
                    </div>
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('blog') }}" class="btn btn-outline-secondary">
                    ← Kembali ke Blog
                </a>
            </div>
        </div>
    </div>
</div>
@endsection