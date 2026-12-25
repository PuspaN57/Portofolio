<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationGroup = 'Journey';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->required()->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Forms\Components\Select::make('category')->options([
                'competition' => 'Competition', 'award' => 'Award',
                'certificate' => 'Certificate', 'academic' => 'Academic',
                'professional_contribution' => 'Professional Contribution',
                'personal_milestone' => 'Personal Milestone',
            ])->required(),
            Forms\Components\TextInput::make('issuer'),
            Forms\Components\DatePicker::make('achieved_at'),
            Forms\Components\Textarea::make('description')->columnSpanFull(),
            Forms\Components\FileUpload::make('image_path')->image()->directory('achievements')->visibility('public'),
            Forms\Components\TextInput::make('credential_url')->url()->columnSpanFull(),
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
            Tables\Columns\TextColumn::make('achieved_at')->date()->sortable(),
            Tables\Columns\TextColumn::make('status')->badge(),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('display_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'edit' => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}