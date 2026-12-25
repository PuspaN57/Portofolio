<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalTransactionCategoryResource\Pages;
use App\Models\Personal\PersonalTransactionCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalTransactionCategoryResource extends Resource
{
    protected static ?string $model = PersonalTransactionCategory::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'Personal Finance';
    protected static ?string $navigationLabel = 'Categories';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Select::make('type')->options(['income' => 'Income', 'expense' => 'Expense'])->required(),
            Forms\Components\ColorPicker::make('color_hex')->default('#E88A43'),
            Forms\Components\TextInput::make('icon'),
            Forms\Components\Toggle::make('is_default'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('type')->badge()->colors(['income' => 'success', 'expense' => 'danger']),
            Tables\Columns\ColorColumn::make('color_hex'),
            Tables\Columns\IconColumn::make('is_default')->boolean(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('type')->options(['income' => 'Income', 'expense' => 'Expense']),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalTransactionCategories::route('/'),
            'create' => Pages\CreatePersonalTransactionCategory::route('/create'),
            'edit' => Pages\EditPersonalTransactionCategory::route('/{record}/edit'),
        ];
    }
}