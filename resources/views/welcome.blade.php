<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ReviseUs - Site de Révision pour Étudiants</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .hero-section {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 60vh;
            }
            .card {
                transition: transform 0.3s ease;
            }
            .card:hover {
                transform: translateY(-5px);
            }
        </style>
    </head>

    <body class="bg-light">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                    <i class="fas fa-graduation-cap me-2"></i>ReviseUs
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('blog.index') }}">Blog</a>
                        </li>
                        @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('posts.index') }}">Posts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('threads.index') }}">Forum</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('messages.index') }}">Messages</a>
                        </li>
                        @endauth
                    </ul>
                    <ul class="navbar-nav">
                        @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Inscription</a>
                        </li>
                        @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="hero-section bg-primary text-white py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1 class="display-4 fw-bold mb-4">Bienvenue sur ReviseUs</h1>
                        <p class="lead mb-4">
                            La plateforme de révision collaborative pour étudiants. Partagez vos épreuves,
                            discutez avec vos pairs et améliorez vos résultats ensemble.
                        </p>
                        <p class="mb-4">
                            Créé par un étudiant de l'ESEC pour faciliter l'apprentissage collectif.
                        </p>
                        @guest
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                            <i class="fas fa-user-plus me-2"></i>S'inscrire
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </a>
                        @else
                        <a href="{{ route('posts.index') }}" class="btn btn-light btn-lg me-3">
                            <i class="fas fa-file-alt me-2"></i>Voir les Posts
                        </a>
                        <a href="{{ route('threads.index') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-comments me-2"></i>Accéder au Forum
                        </a>
                        @endguest
                    </div>
                    <div class="col-lg-4 text-center">
                        <i class="fas fa-graduation-cap display-1 text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="container my-5">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-alt fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Posts & Commentaires</h5>
                            <p class="card-text">
                                Publiez vos épreuves d'examens et recevez des commentaires constructifs
                                de vos camarades étudiants.
                            </p>
                            @auth
                            <a href="{{ route('posts.index') }}" class="btn btn-primary">Voir les Posts</a>
                            @else
                            <span class="text-muted small">Connexion requise</span>
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-comments fa-3x text-success mb-3"></i>
                            <h5 class="card-title">Forum de Discussion</h5>
                            <p class="card-text">
                                Créez des discussions, posez vos questions et partagez vos connaissances
                                avec la communauté étudiante.
                            </p>
                            @auth
                            <a href="{{ route('threads.index') }}" class="btn btn-success">Accéder au Forum</a>
                            @else
                            <span class="text-muted small">Connexion requise</span>
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-blog fa-3x text-info mb-3"></i>
                            <h5 class="card-title">Blog Informatif</h5>
                            <p class="card-text">
                                Découvrez des articles sur les fonctionnalités du site et des conseils
                                d'étude créés par des étudiants.
                            </p>
                            <a href="{{ route('blog.index') }}" class="btn btn-info">Lire le Blog</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-envelope fa-3x text-warning mb-3"></i>
                            <h5 class="card-title">Messages Privés</h5>
                            <p class="card-text">
                                Échangez en privé avec vos camarades de classe pour des discussions
                                personnalisées et confidentielles.
                            </p>
                            @auth
                            <a href="{{ route('messages.index') }}" class="btn btn-warning">Voir les Messages</a>
                            @else
                            <span class="text-muted small">Connexion requise</span>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white py-4 mt-5">
            <div class="container text-center">
                <p class="mb-0">
                    <i class="fas fa-graduation-cap me-2"></i>
                    ReviseUs - Créé par un étudiant de l'ESEC pour les étudiants
                </p>
            </div>
        </footer>

        @yield('content')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/fontawesome.min.js" integrity="sha512-obFNtQ1JKCrxPBPLmYDUevlriATl5EhvwU3CFtdW/HKOkeAe0bbsyZfHO44/f1QyndrZJ464TQvrRP9ZjyXSSA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    </body>
</html>
