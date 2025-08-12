@extends('layouts.app')

@section('title', 'Blog - Website Sederhana')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="text-center mb-5">
                <h1 class="fw-bold">Blog</h1>
                <p class="lead text-muted">Artikel dan informasi terbaru</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            @if($posts->count() > 0)
                @foreach($posts as $post)
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('blog.show', $post) }}" class="text-decoration-none">
                                    {{ $post->title }}
                                </a>
                            </h5>
                            <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    Oleh {{ $post->author }} • {{ $post->created_at->diffForHumans() }}
                                </small>
                                <a href="{{ route('blog.show', $post) }}" class="btn btn-primary btn-sm">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center">
                        <h5>Belum Ada Post</h5>
                        <p class="text-muted">Saat ini belum ada artikel yang tersedia.</p>
                        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                            Buat Post Pertama
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Tentang Blog</h6>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Blog ini berisi artikel-artikel menarik seputar teknologi, 
                        programming, dan topik-topik lainnya.
                    </p>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Post Terbaru</h6>
                </div>
                <div class="card-body">
                    @if($posts->count() > 0)
                        @foreach($posts->take(3) as $post)
                            <div class="mb-3">
                                <a href="{{ route('blog.show', $post) }}" class="text-decoration-none">
                                    <h6 class="mb-1">{{ Str::limit($post->title, 30) }}</h6>
                                </a>
                                <small class="text-muted">{{ $post->created_at->format('d M Y') }}</small>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Belum ada post tersedia</p>
                    @endif
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">Admin</h6>
                </div>
                <div class="card-body">
                    <p class="card-text">Kelola blog posts dari admin panel.</p>
                    <a href="{{ route('admin.posts') }}" class="btn btn-outline-primary btn-sm">
                        Kelola Posts
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection