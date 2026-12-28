<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalBudgetResource\Pages;
use App\Models\Personal\PersonalBudget;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalBudgetResource extends Resource
{
    protected static ?string $model = PersonalBudget::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';
    protected static ?string $navigationGroup = 'Personal Finance';
    protected static ?string $navigationLabel = 'Budgets';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('category_id')
                ->relationship('category', 'name', fn ($query) => $query->where('type', 'expense'))
                ->required()->searchable()->preload(),
            Forms\Components\TextInput::make('month')->required()
                ->placeholder('YYYY-MM')->default(now()->format('Y-m')),
            Forms\Components\TextInput::make('budget_amount')->required()->numeric()->prefix('Rp '),
            Forms\Components\TextInput::make('spent_amount')->numeric()->prefix('Rp ')->default(0),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('month')->sortable(),
            Tables\Columns\TextColumn::make('category.name'),
            Tables\Columns\TextColumn::make('budget_amount')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('spent_amount')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('progress_percent')
                ->label('Progress')->suffix('%')
                ->getStateUsing(fn (PersonalBudget $r) => $r->progress_percent)
                ->color(fn (PersonalBudget $r) => $r->progress_percent > 90 ? 'danger' : ($r->progress_percent > 70 ? 'warning' : 'success')),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('month', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalBudgets::route('/'),
            'create' => Pages\CreatePersonalBudget::route('/create'),
            'edit' => Pages\EditPersonalBudget::route('/{record}/edit'),
        ];
    }
}