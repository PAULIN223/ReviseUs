@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-envelope text-primary me-2"></i>Conversation avec {{ $otherUser->name }}</h1>
                <a href="{{ route('messages.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Retour aux Messages
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Zone des messages -->
            <div class="card shadow mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-comments me-2"></i>Messages</h6>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;" id="messages-container">
                    @forelse($messages as $message)
                        <div class="message mb-3 {{ $message->sender_id === Auth::id() ? 'text-end' : '' }}">
                            <div class="d-inline-block p-3 rounded {{ $message->sender_id === Auth::id() ? 'bg-primary text-white' : 'bg-light' }}" style="max-width: 70%;">
                                <div class="message-content">
                                    {!! nl2br(e($message->content)) !!}
                                </div>
                                <small class="{{ $message->sender_id === Auth::id() ? 'text-light' : 'text-muted' }} mt-1 d-block">
                                    {{ $message->created_at->format('d/m/Y H:i') }}
                                    @if($message->read_at && $message->sender_id === Auth::id())
                                        <i class="fas fa-check ms-1"></i>
                                    @endif
                                </small>
                                @if($message->sender_id !== Auth::id())
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-primary reply-btn" data-message-id="{{ $message->id }}" data-sender-name="{{ $message->sender->name }}">
                                            <i class="fas fa-reply me-1"></i>Répondre
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-comment-slash fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Aucun message dans cette conversation.</p>
                            <p class="text-muted small">Envoyez le premier message !</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Bouton pour répondre aux messages reçus -->
            @if($messages->isNotEmpty() && $messages->last()->sender_id !== Auth::id())
                <div class="alert alert-info">
                    <i class="fas fa-reply me-2"></i>
                    <strong>Vous avez reçu un message !</strong> Utilisez le formulaire ci-dessous pour répondre.
                </div>
            @endif

            <!-- Formulaire nouveau message -->
            <div class="card shadow">
                <div class="card-body">
                    <h6><i class="fas fa-plus me-2"></i>Envoyer un message</h6>
                    <form method="POST" action="{{ route('messages.store', $otherUser) }}" id="message-form">
                        @csrf
                        <div class="mb-3">
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                      name="content" id="message-content" rows="3" placeholder="Tapez votre message..." required></textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Envoyer
                        </button>
                    </form>
                </div>
            </div>

            <!-- JavaScript pour gérer les réponses -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const replyButtons = document.querySelectorAll('.reply-btn');
                    const messageTextarea = document.getElementById('message-content');

                    replyButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            const senderName = this.getAttribute('data-sender-name');

                            // Pré-remplir le textarea avec une réponse
                            messageTextarea.value = `@${senderName} : `;
                            messageTextarea.focus();

                            // Faire défiler vers le formulaire
                            document.getElementById('message-form').scrollIntoView({ behavior: 'smooth' });
                        });
                    });
                });
            </script>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-user me-2"></i>{{ $otherUser->name }}</h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted mb-2">
                        <i class="fas fa-envelope me-1"></i>{{ $otherUser->email }}
                    </p>
                    <p class="small text-muted mb-0">
                        <i class="fas fa-calendar me-1"></i>Membre depuis {{ $otherUser->created_at->format('M Y') }}
                    </p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Rappels</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Soyez respectueux</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Restez sur le sujet académique</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Signalez les abus</li>
                        <li class="mb-0"><i class="fas fa-check text-success me-2"></i>Utilisez les messages pour des échanges privés</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-scroll vers le bas des messages
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;
    });
</script>
@endsection
