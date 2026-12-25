<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialLinkResource\Pages;
use App\Models\SocialLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;
    protected static ?string $navigationIcon = 'heroicon-o-link';
    protected static ?string $navigationGroup = 'Content';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Social Link')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('platform')
                        ->options([
                            'instagram' => 'Instagram',
                            'behance' => 'Behance',
                            'github' => 'GitHub',
                            'linkedin' => 'LinkedIn',
                            'email' => 'Email',
                            'freelance' => 'Freelance',
                            'youtube' => 'YouTube',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('label')->maxLength(120),
                    Forms\Components\TextInput::make('url')->required()->url()->columnSpanFull(),
                    Forms\Components\TextInput::make('icon')->helperText('Heroicon name (opsional)'),
                    Forms\Components\TextInput::make('display_order')->numeric()->default(0),
                    Forms\Components\Toggle::make('is_active')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('platform')->badge()->searchable(),
            Tables\Columns\TextColumn::make('label')->searchable(),
            Tables\Columns\TextColumn::make('url')->limit(40)->copyable(),
            Tables\Columns\TextColumn::make('display_order')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])
        ->filters([
            Tables\Filters\TernaryFilter::make('is_active'),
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
            'index' => Pages\ListSocialLinks::route('/'),
            'create' => Pages\CreateSocialLink::route('/create'),
            'edit' => Pages\EditSocialLink::route('/{record}/edit'),
        ];
    }
}