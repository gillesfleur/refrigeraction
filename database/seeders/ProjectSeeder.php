<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Optimisation Froid Industriel - Plateforme Logistique',
                'client_name' => 'Logistics North-West',
                'industry' => 'logistique',
                'problem' => 'Consommation énergétique excessive due à des équipements vieillissants et un manque de régulation.',
                'solution' => 'Installation d\'un système de régulation intelligente et remplacement des condenseurs par des modèles haute efficacité.',
                'results' => 'Réduction drastique de la facture énergétique et meilleure stabilité des températures.',
                'savings_amount' => 15000.00,
                'savings_percentage' => 25.00,
                'roi_months' => 18,
                'is_featured' => true,
                'is_published' => true,
                'order' => 1,
            ],
            [
                'title' => 'Installation Centrale CO2 transcritique',
                'client_name' => 'Supermarché BioNature',
                'industry' => 'supermarches',
                'problem' => 'Besoin de remplacer un système au R404A devenu obsolète et polluant.',
                'solution' => 'Mise en place d\'une centrale CO2 transcritique avec récupération de chaleur pour l\'eau chaude sanitaire.',
                'results' => 'Conformité F-Gas assurée et chauffage gratuit de l\'eau sanitaire.',
                'savings_amount' => 8500.00,
                'savings_percentage' => 30.00,
                'roi_months' => 24,
                'is_featured' => true,
                'is_published' => true,
                'order' => 2,
            ],
            [
                'title' => 'Refroidissement Process Agroalimentaire',
                'client_name' => 'Salaisons de l\'Est',
                'industry' => 'agroalimentaire',
                'problem' => 'Arrêts de production fréquents dus à des pannes de froid.',
                'solution' => 'Solution de froid redondante avec télésurveillance 24/7 et maintenance prédictive.',
                'results' => 'Zéro arrêt de production depuis l\'installation et fiabilité 100%.',
                'savings_amount' => 12000.00,
                'savings_percentage' => 15.00,
                'roi_months' => 36,
                'is_featured' => false,
                'is_published' => true,
                'order' => 3,
            ],
            [
                'title' => 'Stockage Haute Sécurité - Secteur Pharma',
                'client_name' => 'PharmaPlus Distribution',
                'industry' => 'pharma',
                'problem' => 'Nécessité d\'un contrôle de température ultra-précis (+2°C / +8°C) avec traçabilité.',
                'solution' => 'Installation de chambres froides certifiées avec système d\'enregistrement GAMP 5.',
                'results' => 'Validation réglementaire réussie et sécurité totale des produits sensibles.',
                'savings_amount' => 5000.00,
                'savings_percentage' => 10.00,
                'roi_months' => 48,
                'is_featured' => false,
                'is_published' => true,
                'order' => 4,
            ],
        ];

        foreach ($projects as $projectData) {
            Project::create($projectData);
        }
    }
}
