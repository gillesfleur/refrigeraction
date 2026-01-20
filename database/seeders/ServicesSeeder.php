<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Essentiel',
                'slug' => 'essentiel',
                'subtitle' => 'COP Control',
                'description' => '<p>La solution d\'entrée pour optimiser vos installations frigorifiques. Surveillance et contrôle du COP (Coefficient de Performance) pour des économies immédiates.</p>',
                'features' => [
                    ['feature' => 'Monitoring COP en temps réel', 'included' => true],
                    ['feature' => 'Alertes performance', 'included' => true],
                    ['feature' => 'Rapport mensuel', 'included' => true],
                    ['feature' => 'Support technique', 'included' => true],
                    ['feature' => 'Récupération de chaleur', 'included' => false],
                    ['feature' => 'Intelligence artificielle', 'included' => false],
                ],
                'price_label' => 'Sur devis',
                'is_popular' => false,
                'icon' => 'heroicon-o-bolt',
                'color' => '#2f5bca',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'subtitle' => 'COP+ Heat Boost',
                'description' => '<p>L\'offre complète intégrant la récupération de chaleur fatale. Transformez vos pertes thermiques en économies supplémentaires.</p>',
                'features' => [
                    ['feature' => 'Monitoring COP en temps réel', 'included' => true],
                    ['feature' => 'Alertes performance', 'included' => true],
                    ['feature' => 'Rapport mensuel détaillé', 'included' => true],
                    ['feature' => 'Support technique prioritaire', 'included' => true],
                    ['feature' => 'Récupération de chaleur', 'included' => true],
                    ['feature' => 'Optimisation automatique', 'included' => true],
                    ['feature' => 'Intelligence artificielle', 'included' => false],
                ],
                'price_label' => 'Sur devis',
                'is_popular' => true,
                'icon' => 'heroicon-o-fire',
                'color' => '#ee322e',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Prestige',
                'slug' => 'prestige',
                'subtitle' => 'Full Cold Intelligence',
                'description' => '<p>La solution la plus avancée avec intelligence artificielle embarquée. Anticipation des besoins, maintenance prédictive et optimisation continue.</p>',
                'features' => [
                    ['feature' => 'Monitoring COP en temps réel', 'included' => true],
                    ['feature' => 'Alertes performance avancées', 'included' => true],
                    ['feature' => 'Tableau de bord exécutif', 'included' => true],
                    ['feature' => 'Support technique dédié 24/7', 'included' => true],
                    ['feature' => 'Récupération de chaleur optimisée', 'included' => true],
                    ['feature' => 'Optimisation IA continue', 'included' => true],
                    ['feature' => 'Maintenance prédictive', 'included' => true],
                    ['feature' => 'ROI garanti contractuellement', 'included' => true],
                ],
                'price_label' => 'Sur devis',
                'is_popular' => false,
                'icon' => 'heroicon-o-star',
                'color' => '#1e3a8a',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
