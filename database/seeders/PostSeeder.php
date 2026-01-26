<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@refrigeraction.fr')->first();
        
        if (!$admin) {
            return;
        }

        $posts = [
            [
                'title' => 'Les enjeux de l\'efficacité énergétique en 2026',
                'excerpt' => 'Découvrez pourquoi l\'optimisation énergétique n\'est plus une option mais une nécessité pour les industriels.',
                'content' => 'L\'optimisation énergétique est devenue un pilier central de la stratégie industrielle. Avec la hausse des coûts de l\'énergie et les pressions réglementaires croissantes, les entreprises doivent repenser leurs installations de froid. RéfrigérAction vous accompagne dans cette transition...',
                'is_published' => true,
                'published_at' => now(),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Transition vers le CO2 : ce qu\'il faut savoir',
                'excerpt' => 'Le passage aux fluides naturels comme le CO2 est une étape clé pour la durabilité de vos installations.',
                'content' => 'Le CO2 (R744) s\'impose comme la solution de référence pour le froid commercial et industriel. Ses avantages thermodynamiques et son impact environnemental quasi nul en font un choix d\'avenir. Cependant, son implémentation nécessite une expertise spécifique...',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Maintenance prédictive : l\'avenir du froid industriel',
                'excerpt' => 'Comment l\'IA et l\'IoT transforment la maintenance de vos équipements frigorifiques.',
                'content' => 'Grâce aux capteurs connectés et à l\'analyse de données en temps réel, il est désormais possible d\'anticiper les pannes avant qu\'elles ne surviennent. La maintenance prédictive permet de réduire les arrêts de production et d\'optimiser la durée de vie des compresseurs...',
                'is_published' => true,
                'published_at' => now()->subDays(10),
                'user_id' => $admin->id,
            ],
        ];

        foreach ($posts as $postData) {
            Post::create($postData);
        }
    }
}
