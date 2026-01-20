<?php

namespace Database\Seeders;

use App\Models\GlobalSetting;
use Illuminate\Database\Seeder;

class GlobalSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Général
            ['key' => 'site_name', 'value' => 'RéfrigérAction', 'type' => 'text', 'group' => 'general', 'label' => 'Nom du site'],
            ['key' => 'site_description', 'value' => 'Expert en optimisation énergétique des installations frigorifiques industrielles', 'type' => 'textarea', 'group' => 'general', 'label' => 'Description du site'],

            // Contact
            ['key' => 'phone', 'value' => '+33 1 23 45 67 89', 'type' => 'text', 'group' => 'contact', 'label' => 'Téléphone'],
            ['key' => 'email', 'value' => 'contact@refrigeraction.fr', 'type' => 'text', 'group' => 'contact', 'label' => 'Email'],
            ['key' => 'address', 'value' => '123 Avenue de l\'Innovation, 75001 Paris', 'type' => 'textarea', 'group' => 'contact', 'label' => 'Adresse'],

            // Réseaux sociaux
            ['key' => 'linkedin', 'value' => 'https://linkedin.com/company/refrigeraction', 'type' => 'text', 'group' => 'social', 'label' => 'LinkedIn'],
            ['key' => 'facebook', 'value' => '', 'type' => 'text', 'group' => 'social', 'label' => 'Facebook'],
            ['key' => 'twitter', 'value' => '', 'type' => 'text', 'group' => 'social', 'label' => 'Twitter'],
            ['key' => 'youtube', 'value' => '', 'type' => 'text', 'group' => 'social', 'label' => 'YouTube'],

            // SEO
            ['key' => 'meta_title', 'value' => 'RéfrigérAction - Optimisation énergétique industrielle', 'type' => 'text', 'group' => 'seo', 'label' => 'Titre SEO'],
            ['key' => 'meta_description', 'value' => 'Transformez vos installations frigorifiques en systèmes intelligents. Réduisez 20 à 40% de vos coûts énergétiques avec nos solutions Cold Intelligence.', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Meta description'],
            ['key' => 'google_analytics', 'value' => '', 'type' => 'text', 'group' => 'seo', 'label' => 'Google Analytics'],
        ];

        foreach ($settings as $setting) {
            GlobalSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
