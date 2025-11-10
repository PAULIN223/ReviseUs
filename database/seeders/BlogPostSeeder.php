<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BlogPost::create([
            'title' => 'Bienvenue sur ReviseUs - Site de Révision pour Étudiants',
            'content' => 'ReviseUs est une plateforme dédiée aux étudiants pour partager des épreuves, discuter et réviser ensemble. Créé par un étudiant de l\'ESEC, ce site offre des fonctionnalités uniques pour faciliter l\'apprentissage collaboratif.',
            'author' => 'Étudiant ESEC'
        ]);

        BlogPost::create([
            'title' => 'Comment utiliser la section Posts',
            'content' => 'Dans la section Posts, vous pouvez publier vos épreuves d\'examens, partager des ressources d\'étude et recevoir des commentaires de vos pairs. Assurez-vous d\'être connecté pour pouvoir poster et commenter.',
            'author' => 'Étudiant ESEC'
        ]);

        BlogPost::create([
            'title' => 'Le Forum : Discutez avec d\'autres étudiants',
            'content' => 'Le forum est l\'endroit idéal pour poser des questions, partager des conseils d\'étude et créer des discussions enrichissantes. Créez des threads sur différents sujets et répondez aux messages de vos camarades.',
            'author' => 'Étudiant ESEC'
        ]);

        BlogPost::create([
            'title' => 'Inscription et Connexion Obligatoires',
            'content' => 'Pour accéder pleinement aux fonctionnalités du site (posts, commentaires, forum), vous devez créer un compte et vous connecter. L\'inscription est gratuite et rapide.',
            'author' => 'Étudiant ESEC'
        ]);
    }
}
