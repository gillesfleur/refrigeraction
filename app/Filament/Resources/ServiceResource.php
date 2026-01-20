<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Offres / Services';

    protected static ?string $modelLabel = 'Offre';

    protected static ?string $pluralModelLabel = 'Offres';

    protected static ?string $navigationGroup = 'Contenu';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de l\'offre')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nom de l\'offre')
                            ->placeholder('Ex: Essentiel, Premium, Prestige')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $state, Forms\Set $set) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('subtitle')
                            ->label('Sous-titre')
                            ->placeholder('Ex: COP Control, COP+ Heat Boost')
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('description')
                            ->label('Description')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Fonctionnalités incluses')
                    ->schema([
                        Forms\Components\Repeater::make('features')
                            ->label('Liste des fonctionnalités')
                            ->schema([
                                Forms\Components\TextInput::make('feature')
                                    ->label('Fonctionnalité')
                                    ->required(),
                                Forms\Components\Toggle::make('included')
                                    ->label('Inclus')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->defaultItems(3)
                            ->reorderableWithButtons()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Tarification')
                    ->schema([
                        Forms\Components\TextInput::make('price_from')
                            ->label('Prix à partir de')
                            ->numeric()
                            ->prefix('€'),
                        Forms\Components\TextInput::make('price_label')
                            ->label('Libellé du prix')
                            ->placeholder('Ex: Sur devis, À partir de...')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Apparence')
                    ->schema([
                        Forms\Components\Select::make('icon')
                            ->label('Icône')
                            ->options([
                                'heroicon-o-bolt' => 'Éclair',
                                'heroicon-o-fire' => 'Feu',
                                'heroicon-o-star' => 'Étoile',
                                'heroicon-o-shield-check' => 'Bouclier',
                                'heroicon-o-cpu-chip' => 'Puce',
                                'heroicon-o-chart-bar' => 'Graphique',
                                'heroicon-o-cog-6-tooth' => 'Engrenage',
                                'heroicon-o-cube' => 'Cube',
                            ])
                            ->searchable(),
                        Forms\Components\ColorPicker::make('color')
                            ->label('Couleur d\'accent'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Options')
                    ->schema([
                        Forms\Components\Toggle::make('is_popular')
                            ->label('Offre populaire')
                            ->helperText('Mettre en avant cette offre'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                        Forms\Components\TextInput::make('order')
                            ->label('Ordre d\'affichage')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subtitle')
                    ->label('Sous-titre')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('price_label')
                    ->label('Prix')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_popular')
                    ->label('Populaire')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('order')
                    ->label('Ordre')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
                Tables\Filters\TernaryFilter::make('is_popular')
                    ->label('Populaire'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order')
            ->reorderable('order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
