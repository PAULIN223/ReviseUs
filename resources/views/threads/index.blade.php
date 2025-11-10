@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-comments text-success me-2"></i>Forum de Discussion</h1>
                <a href="{{ route('threads.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Nouveau Thread
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($threads as $thread)
                <div class="card mb-4 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-1">
                                <a href="{{ route('threads.show', $thread) }}" class="text-decoration-none">
                                    {{ $thread->title }}
                                </a>
                            </h5>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>{{ $thread->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <p class="card-text text-truncate">{{ Str::limit($thread->content, 200) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="fas fa-user me-1"></i>Par {{ $thread->user->name }}
                            </div>
                            <div>
                                <span class="badge bg-success me-2">
                                    <i class="fas fa-reply me-1"></i>{{ $thread->replies->count() }} réponses
                                </span>
                                @if($thread->user_id === Auth::id())
                                    <a href="{{ route('threads.edit', $thread) }}" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('threads.destroy', $thread) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce thread ?')">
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
                    <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucune discussion pour le moment</h4>
                    <p class="text-muted">Soyez le premier à lancer une discussion !</p>
                    <a href="{{ route('threads.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Créer le premier thread
                    </a>
                </div>
            @endforelse

            {{ $threads->links() }}
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>À propos du Forum</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">
                        Posez vos questions, partagez vos connaissances et discutez avec
                        vos camarades étudiants. Le forum est là pour vous aider !
                    </p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('threads.create') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-plus me-1"></i>Nouveau Thread
                        </a>
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-file-alt me-1"></i>Voir les Posts
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
