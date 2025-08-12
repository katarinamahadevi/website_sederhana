@extends('layouts.app')

@section('title', $post->title . ' - Blog')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>
                    <li class="breadcrumb-item active">{{ $post->title }}</li>
                </ol>
            </nav>

            <article class="card">
                <div class="card-body">
                    <header class="mb-4">
                        <h1 class="fw-bold">{{ $post->title }}</h1>
                        <div class="text-muted">
                            <small>
                                Oleh <strong>{{ $post->author }}</strong> • 
                                {{ $post->created_at->format('d F Y') }} • 
                                {{ $post->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </header>

                    <div class="content">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                </div>
            </article>

            <div class="mt-4">
                <a href="{{ route('blog') }}" class="btn btn-outline-primary">
                    ← Kembali ke Blog
                </a>
            </div>
        </div>
    </div>
</div>
@endsection