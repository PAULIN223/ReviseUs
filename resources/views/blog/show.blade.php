@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $blogPost->title }}</li>
                </ol>
            </nav>

            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">{{ $blogPost->title }}</h3>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>Par {{ $blogPost->author }}
                            <i class="fas fa-calendar ms-3 me-1"></i>{{ $blogPost->created_at->format('d/m/Y à H:i') }}
                        </small>
                    </div>
                    <div class="blog-content">
                        {!! nl2br(e($blogPost->content)) !!}
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('blog.index') }}" class="btn btn-outline-info">
                    <i class="fas fa-arrow-left me-2"></i>Retour au Blog
                </a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Articles Récents</h6>
                </div>
                <div class="card-body">
                    @foreach($recentPosts->take(3) as $recentPost)
                        @if($recentPost->id !== $blogPost->id)
                            <div class="mb-3">
                                <h6 class="mb-1">
                                    <a href="{{ route('blog.show', $recentPost) }}" class="text-decoration-none">
                                        {{ Str::limit($recentPost->title, 40) }}
                                    </a>
                                </h6>
                                <small class="text-muted">{{ $recentPost->created_at->format('d/m/Y') }}</small>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>ReviseUs</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">
                        Une plateforme collaborative pour les étudiants,
                        créée par un étudiant pour les étudiants.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-file-alt me-1"></i>Posts
                        </a>
                        <a href="{{ route('threads.index') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-comments me-1"></i>Forum
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
