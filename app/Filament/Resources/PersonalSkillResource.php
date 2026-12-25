<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalSkillResource\Pages;
use App\Models\Personal\PersonalSkill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalSkillResource extends Resource
{
    protected static ?string $model = PersonalSkill::class;
    protected static ?string $navigationIcon = 'heroicon-o-sparkles';
    protected static ?string $navigationGroup = 'Personal Growth';
    protected static ?string $navigationLabel = 'Skills';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Skill')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')->required(),
                    Forms\Components\Select::make('category')->options([
                        'blender' => 'Blender',
                        '3d_modeling' => '3D Modeling',
                        'sculpting' => 'Sculpting',
                        'texturing' => 'Texturing',
                        'rendering' => 'Rendering',
                        '3d_animation' => '3D Animation',
                        'programming' => 'Programming',
                        'english' => 'Bahasa Inggris',
                        'design' => 'Desain Grafis',
                        'public_speaking' => 'Public Speaking',
                        'health' => 'Olahraga & Kesehatan',
                        'spiritual' => 'Rutinitas Ibadah',
                        'sleep' => 'Kualitas Tidur',
                    ])->required(),
                    Forms\Components\TextInput::make('current_level')->numeric()->minValue(0)->maxValue(100)->suffix('%')->default(0),
                    Forms\Components\TextInput::make('target_level')->numeric()->minValue(0)->maxValue(100)->suffix('%')->default(100),
                    Forms\Components\ColorPicker::make('color_hex')->default('#E88A43'),
                    Forms\Components\DatePicker::make('started_at'),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Learning Logs')
                ->schema([
                    Forms\Components\Repeater::make('logs')
                        ->relationship('logs')
                        ->schema([
                            Forms\Components\DatePicker::make('log_date')->required(),
                            Forms\Components\TextInput::make('duration_minutes')->numeric()->suffix('menit')->required(),
                            Forms\Components\TextInput::make('resource_url')->url(),
                            Forms\Components\Textarea::make('notes'),
                        ])->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('current_level')->suffix('%')->sortable(),
            Tables\Columns\TextColumn::make('target_level')->suffix('%'),
            Tables\Columns\TextColumn::make('total_hours')->label('Total Jam')->suffix(' jam')
                ->getStateUsing(fn (PersonalSkill $r) => $r->total_hours),
            Tables\Columns\TextColumn::make('hours_this_month')->label('Bulan Ini')->suffix(' jam')
                ->getStateUsing(fn (PersonalSkill $r) => $r->hours_this_month),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('category')->options([
                'blender' => 'Blender', '3d_modeling' => '3D Modeling',
                'sculpting' => 'Sculpting', 'texturing' => 'Texturing',
                'rendering' => 'Rendering', '3d_animation' => '3D Animation',
                'programming' => 'Programming', 'english' => 'Bahasa Inggris',
                'design' => 'Desain Grafis', 'public_speaking' => 'Public Speaking',
                'health' => 'Olahraga & Kesehatan', 'spiritual' => 'Rutinitas Ibadah',
                'sleep' => 'Kualitas Tidur',
            ]),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalSkills::route('/'),
            'create' => Pages\CreatePersonalSkill::route('/create'),
            'edit' => Pages\EditPersonalSkill::route('/{record}/edit'),
        ];
    }
}