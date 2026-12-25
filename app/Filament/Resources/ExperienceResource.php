<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExperienceResource\Pages;
use App\Models\Experience;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Journey';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Experience')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('organization')->required(),
                    Forms\Components\TextInput::make('position')->required(),
                    Forms\Components\Select::make('category')->options([
                        'internship' => 'Internship', 'freelance' => 'Freelance',
                        'professional_work' => 'Professional Work', 'mentoring' => 'Mentoring',
                        'collaboration' => 'Collaboration', 'production' => 'Production',
                        'volunteering' => 'Volunteering',
                    ])->required(),
                    Forms\Components\DatePicker::make('start_date'),
                    Forms\Components\DatePicker::make('end_date'),
                    Forms\Components\Toggle::make('is_current'),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Textarea::make('responsibilities')->columnSpanFull(),
                    Forms\Components\Textarea::make('skills')->columnSpanFull(),
                    Forms\Components\FileUpload::make('documentation_path')->image()->directory('experiences')->visibility('public'),
                ]),
            Forms\Components\Section::make('Publishing')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
                        ->default('draft')->required(),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\TextInput::make('display_order')->numeric()->default(0),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('organization')->searchable(),
            Tables\Columns\TextColumn::make('position')->searchable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('status')->badge(),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('display_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExperiences::route('/'),
            'create' => Pages\CreateExperience::route('/create'),
            'edit' => Pages\EditExperience::route('/{record}/edit'),
        ];
    }
}