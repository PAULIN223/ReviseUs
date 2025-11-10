@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <h1><i class="fas fa-blog text-info me-2"></i>Blog ReviseUs</h1>
                <p class="lead text-muted">Découvrez les fonctionnalités du site et des conseils d'étude</p>
            </div>

            @forelse($blogPosts as $post)
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-3">
                            <a href="{{ route('blog.show', $post) }}" class="text-decoration-none text-info">
                                {{ $post->title }}
                            </a>
                        </h4>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>Par {{ $post->author }}
                                <i class="fas fa-calendar ms-3 me-1"></i>{{ $post->created_at->format('d/m/Y') }}
                            </small>
                        </div>
                        <p class="card-text">{{ Str::limit($post->content, 300) }}</p>
                        <a href="{{ route('blog.show', $post) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye me-1"></i>Lire la suite
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-blog fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucun article pour le moment</h4>
                    <p class="text-muted">Revenez bientôt pour de nouveaux contenus !</p>
                </div>
            @endforelse

            {{ $blogPosts->links() }}
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>À propos du Blog</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">
                        Le blog ReviseUs vous présente les fonctionnalités du site,
                        des conseils d'étude et des informations utiles pour votre réussite.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-file-alt me-1"></i>Voir les Posts
                        </a>
                        <a href="{{ route('threads.index') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-comments me-1"></i>Aller au Forum
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>ReviseUs</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">
                        Créé par un étudiant de l'ESEC pour aider ses camarades
                        dans leur parcours académique.
                    </p>
                    <div class="text-center">
                        <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
