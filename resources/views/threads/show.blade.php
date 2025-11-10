@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Thread principal -->
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">{{ $thread->title }}</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>Par {{ $thread->user->name }}
                            <i class="fas fa-calendar ms-3 me-1"></i>{{ $thread->created_at->format('d/m/Y à H:i') }}
                        </small>
                    </div>
                    <div class="thread-content">
                        {!! nl2br(e($thread->content)) !!}
                    </div>
                    @if($thread->user_id === Auth::id())
                        <div class="mt-3">
                            <a href="{{ route('threads.edit', $thread) }}" class="btn btn-sm btn-outline-light me-2">
                                <i class="fas fa-edit me-1"></i>Modifier
                            </a>
                            <form method="POST" action="{{ route('threads.destroy', $thread) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce thread ?')">
                                    <i class="fas fa-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Section réponses -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-reply me-2"></i>Réponses ({{ $thread->replies->count() }})</h5>
                </div>
                <div class="card-body">
                    @forelse($thread->replies as $reply)
                        <div class="reply mb-3 p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <strong>{{ $reply->user->name }}</strong>
                                <small class="text-muted">{{ $reply->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <p class="mb-2">{{ $reply->content }}</p>
                            @if($reply->user_id === Auth::id())
                                <form method="POST" action="{{ route('threads.destroyReply', [$thread, $reply]) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette réponse ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">
                            <i class="fas fa-comment-slash me-2"></i>Aucune réponse pour le moment.
                        </p>
                    @endforelse

                    <!-- Formulaire nouvelle réponse -->
                    <div class="mt-4">
                        <h6><i class="fas fa-plus me-2"></i>Répondre à cette discussion</h6>
                        <form method="POST" action="{{ route('threads.storeReply', $thread) }}">
                            @csrf
                            <div class="mb-3">
                                <textarea class="form-control @error('content') is-invalid @enderror"
                                          name="content" rows="4" placeholder="Votre réponse..." required></textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-reply me-2"></i>Répondre
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('threads.index') }}" class="btn btn-outline-success">
                            <i class="fas fa-arrow-left me-1"></i>Retour au Forum
                        </a>
                        <a href="{{ route('threads.create') }}" class="btn btn-outline-info">
                            <i class="fas fa-plus me-1"></i>Nouveau Thread
                        </a>
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-file-alt me-1"></i>Voir les Posts
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Règles du Forum</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Restez poli et respectueux</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Utilisez un titre clair</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Fournissez des détails</li>
                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Aidez les autres étudiants</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
