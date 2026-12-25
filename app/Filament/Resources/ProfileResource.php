<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfileResource\Pages;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'Content';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identity')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->relationship('user', 'name')->required(),
                    Forms\Components\TextInput::make('full_name')->required()->maxLength(180),
                    Forms\Components\TextInput::make('display_name'),
                    Forms\Components\TextInput::make('tagline'),
                    Forms\Components\TextInput::make('alternative_tagline')->columnSpanFull(),
                    Forms\Components\TextInput::make('location'),
                    Forms\Components\TextInput::make('email_public')->email(),
                    Forms\Components\TextInput::make('phone_public'),
                    Forms\Components\TagsInput::make('professional_identities')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Content')
                ->schema([
                    Forms\Components\Textarea::make('bio')->rows(4)->columnSpanFull(),
                    Forms\Components\Textarea::make('philosophy')->rows(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('vision')->rows(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('goals')->rows(3)->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Media')
                ->columns(2)
                ->schema([
                    Forms\Components\FileUpload::make('avatar_path')
                        ->image()->directory('profile')->visibility('public'),
                    Forms\Components\FileUpload::make('cover_path')
                        ->image()->directory('profile')->visibility('public'),
                ]),

            Forms\Components\Section::make('Publishing')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options(['draft' => 'Draft', 'published' => 'Published'])
                        ->default('draft')->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('full_name')->searchable(),
            Tables\Columns\TextColumn::make('user.name')->label('User'),
            Tables\Columns\TextColumn::make('status')->badge(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}