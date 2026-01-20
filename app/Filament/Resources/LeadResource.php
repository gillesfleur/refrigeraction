<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Models\Lead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Demandes / Leads';

    protected static ?string $modelLabel = 'Demande';

    protected static ?string $pluralModelLabel = 'Demandes';

    protected static ?string $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'new')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations entreprise')
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->label('Nom de l\'entreprise')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('contact_name')
                            ->label('Nom du contact')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Qualification')
                    ->schema([
                        Forms\Components\Select::make('industry')
                            ->label('Secteur d\'activité')
                            ->options(Lead::getIndustries())
                            ->searchable(),
                        Forms\Components\TextInput::make('surface_area')
                            ->label('Surface (m²)')
                            ->numeric()
                            ->suffix('m²'),
                        Forms\Components\TextInput::make('current_energy_bill')
                            ->label('Facture énergétique annuelle')
                            ->numeric()
                            ->prefix('€')
                            ->helperText('Budget énergétique actuel'),
                        Forms\Components\Select::make('source')
                            ->label('Source')
                            ->options(Lead::getSources())
                            ->default('website'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Message')
                    ->schema([
                        Forms\Components\Textarea::make('message')
                            ->label('Message du prospect')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Suivi commercial')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Statut')
                            ->options(Lead::getStatuses())
                            ->default('new')
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('assigned_to')
                            ->label('Assigné à')
                            ->relationship('assignedUser', 'name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\DateTimePicker::make('contacted_at')
                            ->label('Date de contact'),
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes internes')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->label('Entreprise')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('contact_name')
                    ->label('Contact')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email copié'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Tél.')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('industry')
                    ->label('Secteur')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Lead::getIndustries()[$state] ?? '-'),
                Tables\Columns\TextColumn::make('current_energy_bill')
                    ->label('Budget énergie')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Lead::getStatuses()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'danger',
                        'contacted' => 'warning',
                        'qualified' => 'info',
                        'proposal' => 'primary',
                        'won' => 'success',
                        'lost' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('assignedUser.name')
                    ->label('Assigné à')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Reçu le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options(Lead::getStatuses()),
                Tables\Filters\SelectFilter::make('industry')
                    ->label('Secteur')
                    ->options(Lead::getIndustries()),
                Tables\Filters\SelectFilter::make('source')
                    ->label('Source')
                    ->options(Lead::getSources()),
                Tables\Filters\SelectFilter::make('assigned_to')
                    ->label('Assigné à')
                    ->relationship('assignedUser', 'name'),
            ])
            ->actions([
                Tables\Actions\Action::make('mark_contacted')
                    ->label('Marquer contacté')
                    ->icon('heroicon-o-phone')
                    ->color('success')
                    ->action(function (Lead $record) {
                        $record->update([
                            'status' => 'contacted',
                            'contacted_at' => now(),
                        ]);
                    })
                    ->visible(fn (Lead $record) => $record->status === 'new'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
