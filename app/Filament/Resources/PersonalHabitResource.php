<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalHabitResource\Pages;
use App\Models\Personal\PersonalHabit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalHabitResource extends Resource
{
    protected static ?string $model = PersonalHabit::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?string $navigationGroup = 'Personal Growth';
    protected static ?string $navigationLabel = 'Habits';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Habit')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')->required(),
                    Forms\Components\TextInput::make('description'),
                    Forms\Components\Select::make('category')->options([
                        'health' => 'Kesehatan', 'spiritual' => 'Spiritual',
                        'learning' => 'Belajar', 'creative' => 'Kreatif',
                    ]),
                    Forms\Components\Select::make('frequency')->options([
                        'daily' => 'Harian', 'weekly' => 'Mingguan',
                    ])->default('daily')->required(),
                    Forms\Components\TextInput::make('target_per_week')->numeric()->default(7),
                    Forms\Components\TextInput::make('color_hex')->default('#E88A43'),
                    Forms\Components\TextInput::make('icon'),
                    Forms\Components\Toggle::make('is_active')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('frequency'),
            Tables\Columns\TextColumn::make('target_per_week')->label('Target/minggu'),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('category')->options([
                'health' => 'Kesehatan', 'spiritual' => 'Spiritual',
                'learning' => 'Belajar', 'creative' => 'Kreatif',
            ]),
            Tables\Filters\TernaryFilter::make('is_active'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalHabits::route('/'),
            'create' => Pages\CreatePersonalHabit::route('/create'),
            'edit' => Pages\EditPersonalHabit::route('/{record}/edit'),
        ];
    }
}