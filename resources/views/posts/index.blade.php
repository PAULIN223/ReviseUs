@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-file-alt text-primary me-2"></i>Posts des Étudiants</h1>
                <a href="{{ route('posts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Nouveau Post
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($posts as $post)
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="mb-2">
                            <h5 class="card-title mb-1">
                                <a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-primary">
                                    <i class="fas fa-file-alt me-2"></i>{{ $post->title }}
                                </a>
                            </h5>
                            <small class="text-muted">
                                <i class="fas fa-tag me-1"></i>{{ $post->subject }}
                            </small>
                        </div>
                        <p class="card-text text-truncate">{{ Str::limit($post->content, 150) }}</p>
                        @if($post->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Image du post" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="fas fa-user me-1"></i>Par {{ $post->user->name }}
                                <i class="fas fa-calendar ms-3 me-1"></i>{{ $post->created_at->format('d/m/Y') }}
                            </div>
                            <div>
                                <span class="badge bg-secondary me-2">
                                    <i class="fas fa-comments me-1"></i>{{ $post->comments->count() }}
                                </span>
                                @if($post->user_id !== Auth::id())
                                    <a href="{{ route('messages.show', $post->user_id) }}" class="btn btn-sm btn-outline-info me-2" title="Envoyer un message">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                @endif
                                @if($post->user_id === Auth::id())
                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce post ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucun post pour le moment</h4>
                    <p class="text-muted">Soyez le premier à partager une épreuve !</p>
                    <a href="{{ route('posts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Créer le premier post
                    </a>
                </div>
            @endforelse

            {{ $posts->links() }}
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>À propos des Posts</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">
                        Partagez vos épreuves d'examens, vos exercices et vos ressources d'étude.
                        Recevez des commentaires et des conseils de vos camarades.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('posts.create') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>Nouveau Post
                        </a>
                        <a href="{{ route('threads.index') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-comments me-1"></i>Aller au Forum
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
