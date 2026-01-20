<?php

namespace App\Filament\Pages;

use App\Models\GlobalSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.manage-settings';

    protected static ?string $navigationLabel = 'Paramètres';

    protected static ?string $title = 'Paramètres du site';

    protected static ?string $navigationGroup = 'Configuration';

    protected static ?int $navigationSort = 99;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'site_name' => GlobalSetting::get('site_name', 'RéfrigérAction'),
            'site_description' => GlobalSetting::get('site_description', ''),
            'phone' => GlobalSetting::get('phone', ''),
            'email' => GlobalSetting::get('email', ''),
            'address' => GlobalSetting::get('address', ''),
            'linkedin' => GlobalSetting::get('linkedin', ''),
            'facebook' => GlobalSetting::get('facebook', ''),
            'twitter' => GlobalSetting::get('twitter', ''),
            'youtube' => GlobalSetting::get('youtube', ''),
            'meta_title' => GlobalSetting::get('meta_title', ''),
            'meta_description' => GlobalSetting::get('meta_description', ''),
            'google_analytics' => GlobalSetting::get('google_analytics', ''),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Général')
                            ->icon('heroicon-o-home')
                            ->schema([
                                Forms\Components\TextInput::make('site_name')
                                    ->label('Nom du site')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('site_description')
                                    ->label('Description du site')
                                    ->rows(3),
                            ]),

                        Forms\Components\Tabs\Tab::make('Contact')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                Forms\Components\TextInput::make('phone')
                                    ->label('Téléphone')
                                    ->tel()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->maxLength(255),
                                Forms\Components\Textarea::make('address')
                                    ->label('Adresse')
                                    ->rows(3),
                            ]),

                        Forms\Components\Tabs\Tab::make('Réseaux sociaux')
                            ->icon('heroicon-o-share')
                            ->schema([
                                Forms\Components\TextInput::make('linkedin')
                                    ->label('LinkedIn')
                                    ->url()
                                    ->prefix('https://')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('facebook')
                                    ->label('Facebook')
                                    ->url()
                                    ->prefix('https://')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('twitter')
                                    ->label('Twitter / X')
                                    ->url()
                                    ->prefix('https://')
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('youtube')
                                    ->label('YouTube')
                                    ->url()
                                    ->prefix('https://')
                                    ->maxLength(255),
                            ]),

                        Forms\Components\Tabs\Tab::make('SEO')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Forms\Components\TextInput::make('meta_title')
                                    ->label('Titre SEO par défaut')
                                    ->maxLength(60),
                                Forms\Components\Textarea::make('meta_description')
                                    ->label('Meta description par défaut')
                                    ->maxLength(160)
                                    ->rows(2),
                                Forms\Components\TextInput::make('google_analytics')
                                    ->label('Google Analytics ID')
                                    ->placeholder('G-XXXXXXXXXX')
                                    ->maxLength(255),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            GlobalSetting::set($key, $value);
        }

        Notification::make()
            ->title('Paramètres sauvegardés')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('save')
                ->label('Sauvegarder')
                ->submit('save'),
        ];
    }
}
