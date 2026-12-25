<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SkillResource\Pages;
use App\Models\Skill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Content';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Skill')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()->maxLength(120),
                    Forms\Components\Select::make('category')
                        ->options([
                            '3d_animation' => '3D & Animation',
                            'creative_design' => 'Creative Design',
                            'software_development' => 'Software Development',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('icon'),
                    Forms\Components\TextInput::make('proficiency')
                        ->numeric()->minValue(0)->maxValue(100)->suffix('%'),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\TextInput::make('display_order')->numeric()->default(0),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('proficiency')->suffix('%')->sortable(),
            Tables\Columns\IconColumn::make('is_featured')->boolean(),
            Tables\Columns\TextColumn::make('display_order')->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('category')->options([
                '3d_animation' => '3D & Animation',
                'creative_design' => 'Creative Design',
                'software_development' => 'Software Development',
            ]),
            Tables\Filters\TernaryFilter::make('is_featured'),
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
        ->defaultSort('display_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSkills::route('/'),
            'create' => Pages\CreateSkill::route('/create'),
            'edit' => Pages\EditSkill::route('/{record}/edit'),
        ];
    }
}