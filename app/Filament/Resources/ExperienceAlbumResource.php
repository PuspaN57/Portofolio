<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExperienceAlbumResource\Pages;
use App\Models\ExperienceAlbum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ExperienceAlbumResource extends Resource
{
    protected static ?string $model = ExperienceAlbum::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Journey';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->required()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Forms\Components\Select::make('category')->options([
                'education' => 'Education', 'internship' => 'Internship',
                'professional_work' => 'Professional Work', 'mentoring' => 'Mentoring',
                'competition' => 'Competition', 'collaboration' => 'Collaboration',
                'behind_the_scenes' => 'Behind The Scenes', 'campus_activities' => 'Campus Activities',
                'personal_milestones' => 'Personal Milestones',
            ])->required(),
            Forms\Components\DatePicker::make('event_date'),
            Forms\Components\TextInput::make('location'),
            Forms\Components\Textarea::make('description')->columnSpanFull(),
            Forms\Components\FileUpload::make('cover_photo_path')->image()->directory('albums/cover')->visibility('public'),
            Forms\Components\Repeater::make('photos')->relationship('photos')->schema([
                Forms\Components\FileUpload::make('photo_path')->image()->directory('albums/photos')->visibility('public')->required(),
                Forms\Components\TextInput::make('caption'),
                Forms\Components\TextInput::make('display_order')->numeric()->default(0),
            ])->collapsible()->columnSpanFull(),
            Forms\Components\Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft'),
            Forms\Components\Toggle::make('is_featured'),
            Forms\Components\TextInput::make('display_order')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('status')->badge(),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('display_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExperienceAlbums::route('/'),
            'create' => Pages\CreateExperienceAlbum::route('/create'),
            'edit' => Pages\EditExperienceAlbum::route('/{record}/edit'),
        ];
    }
}