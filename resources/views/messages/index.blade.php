@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-envelope text-primary me-2"></i>Mes Messages</h1>
                <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux Posts
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($conversations as $conversation)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-1">
                                    <a href="{{ route('messages.show', $conversation['user']->id) }}" class="text-decoration-none">
                                        {{ $conversation['user']->name }}
                                    </a>
                                </h6>
                                <p class="card-text text-muted small mb-1">
                                    {{ Str::limit($conversation['last_message']->content, 100) }}
                                </p>
                                <small class="text-muted">
                                    {{ $conversation['last_message']->created_at->diffForHumans() }}
                                </small>
                            </div>
                            @if($conversation['unread_count'] > 0)
                                <div class="ms-3">
                                    <span class="badge bg-danger rounded-pill">
                                        {{ $conversation['unread_count'] }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-envelope-open fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucun message pour le moment</h4>
                    <p class="text-muted">Commencez une conversation avec un autre étudiant !</p>
                </div>
            @endforelse
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>À propos des Messages</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-3">
                        Échangez en privé avec vos camarades de classe. Gardez vos conversations respectueuses et utiles.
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
        </div>
    </div>
</div>
@endsection
