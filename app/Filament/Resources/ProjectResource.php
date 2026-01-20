<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Cas Clients';

    protected static ?string $modelLabel = 'Cas Client';

    protected static ?string $pluralModelLabel = 'Cas Clients';

    protected static ?string $navigationGroup = 'Contenu';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations générales')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Titre du projet')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $state, Forms\Set $set) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('client_name')
                            ->label('Nom du client')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('industry')
                            ->label('Secteur d\'activité')
                            ->options(Project::getIndustries())
                            ->required()
                            ->searchable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Problème > Solution > Résultat')
                    ->description('Décrivez le cas client selon la structure ROI')
                    ->schema([
                        Forms\Components\RichEditor::make('problem')
                            ->label('Le problème initial')
                            ->required()
                            ->columnSpanFull()
                            ->helperText('Décrivez la situation avant l\'intervention'),
                        Forms\Components\RichEditor::make('solution')
                            ->label('La solution apportée')
                            ->required()
                            ->columnSpanFull()
                            ->helperText('Détaillez les systèmes installés et la méthodologie'),
                        Forms\Components\RichEditor::make('results')
                            ->label('Les résultats obtenus')
                            ->required()
                            ->columnSpanFull()
                            ->helperText('Mettez en avant les performances mesurées'),
                    ]),

                Forms\Components\Section::make('Chiffres clés (ROI)')
                    ->schema([
                        Forms\Components\TextInput::make('savings_amount')
                            ->label('Économies réalisées (€/an)')
                            ->numeric()
                            ->prefix('€')
                            ->helperText('Montant annuel économisé'),
                        Forms\Components\TextInput::make('savings_percentage')
                            ->label('Pourcentage d\'économie')
                            ->numeric()
                            ->suffix('%')
                            ->maxValue(100),
                        Forms\Components\TextInput::make('roi_months')
                            ->label('ROI (mois)')
                            ->numeric()
                            ->suffix('mois')
                            ->helperText('Temps de retour sur investissement'),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Médias')
                    ->schema([
                        Forms\Components\FileUpload::make('featured_image')
                            ->label('Image principale')
                            ->image()
                            ->directory('projects')
                            ->imageEditor(),
                        Forms\Components\FileUpload::make('images')
                            ->label('Galerie photos')
                            ->multiple()
                            ->image()
                            ->directory('projects')
                            ->reorderable()
                            ->maxFiles(10),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Témoignage client')
                    ->schema([
                        Forms\Components\Textarea::make('testimonial')
                            ->label('Citation du client')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('testimonial_author')
                            ->label('Nom de l\'auteur')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('testimonial_position')
                            ->label('Poste / Fonction')
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Publication')
                    ->schema([
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Mettre en avant')
                            ->helperText('Afficher sur la page d\'accueil'),
                        Forms\Components\Toggle::make('is_published')
                            ->label('Publié')
                            ->default(false),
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
                Tables\Columns\ImageColumn::make('featured_image')
                    ->label('Image')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('client_name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('industry')
                    ->label('Secteur')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Project::getIndustries()[$state] ?? $state),
                Tables\Columns\TextColumn::make('savings_amount')
                    ->label('Économies')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('savings_percentage')
                    ->label('% Économie')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('À la une')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publié')
                    ->boolean(),
                Tables\Columns\TextColumn::make('order')
                    ->label('Ordre')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('industry')
                    ->label('Secteur')
                    ->options(Project::getIndustries()),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Publié'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('À la une'),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
