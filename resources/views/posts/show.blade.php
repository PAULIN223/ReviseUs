@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Post principal -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ $post->title }}</h4>
                        <span class="badge bg-light text-dark">{{ $post->subject }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>Par {{ $post->user->name }}
                            <i class="fas fa-calendar ms-3 me-1"></i>{{ $post->created_at->format('d/m/Y à H:i') }}
                        </small>
                    </div>
                    <div class="post-content">
                        {!! nl2br(e($post->content)) !!}
                    </div>
                    @if($post->image)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="Image du post" class="img-fluid rounded shadow-sm" style="max-width: 100%; height: auto;">
                        </div>
                    @endif
                    @if($post->user_id !== Auth::id())
                        <div class="mt-3">
                            <a href="{{ route('messages.show', $post->user_id) }}" class="btn btn-sm btn-outline-info">
                                <i class="fas fa-envelope me-1"></i>Envoyer un message
                            </a>
                        </div>
                    @endif
                    @if($post->user_id === Auth::id())
                        <div class="mt-3">
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-primary me-2">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce post ?')">
                                    <i class="fas fa-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Section commentaires -->
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Commentaires ({{ $post->comments->count() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($post->comments as $comment)
                        <div class="comment mb-3 p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <strong>{{ $comment->user->name }}</strong>
                                <small class="text-muted">{{ $comment->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <p class="mb-2">{{ $comment->content }}</p>
                            @if($comment->user_id === Auth::id())
                                <form method="POST" action="{{ route('posts.destroyComment', [$post, $comment]) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce commentaire ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">
                            <i class="fas fa-comment-slash me-2"></i>Aucun commentaire pour le moment.
                        </p>
                    @endforelse

                    <!-- Formulaire nouveau commentaire -->
                    <div class="mt-4">
                        <h6><i class="fas fa-plus me-2"></i>Ajouter un commentaire</h6>
                        <form method="POST" action="{{ route('posts.storeComment', $post) }}">
                            @csrf
                            <div class="mb-3">
                                <textarea class="form-control @error('content') is-invalid @enderror"
                                          name="content" rows="3" placeholder="Votre commentaire..." required></textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-paper-plane me-2"></i>Commenter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-1"></i>Retour aux Posts
                        </a>
                        <a href="{{ route('posts.create') }}" class="btn btn-outline-success">
                            <i class="fas fa-plus me-1"></i>Nouveau Post
                        </a>
                        <a href="{{ route('threads.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-comments me-1"></i>Aller au Forum
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Conseils</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Soyez respectueux dans vos commentaires</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Partagez des ressources utiles</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Aidez vos camarades</li>
                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Signalez les contenus inappropriés</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
