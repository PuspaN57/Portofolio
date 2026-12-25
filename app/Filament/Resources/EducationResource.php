<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EducationResource\Pages;
use App\Models\Education;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EducationResource extends Resource
{
    protected static ?string $model = Education::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Journey';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('institution')->required(),
            Forms\Components\TextInput::make('major'),
            Forms\Components\TextInput::make('degree'),
            Forms\Components\DatePicker::make('start_date'),
            Forms\Components\DatePicker::make('end_date'),
            Forms\Components\Toggle::make('is_current'),
            Forms\Components\TextInput::make('location'),
            Forms\Components\TextInput::make('gpa'),
            Forms\Components\Textarea::make('description')->columnSpanFull(),
            Forms\Components\FileUpload::make('logo_path')->image()->directory('education')->visibility('public'),
            Forms\Components\Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('published'),
            Forms\Components\TextInput::make('display_order')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('institution')->searchable(),
            Tables\Columns\TextColumn::make('major'),
            Tables\Columns\TextColumn::make('degree'),
            Tables\Columns\TextColumn::make('start_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('status')->badge(),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('display_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEducation::route('/'),
            'create' => Pages\CreateEducation::route('/create'),
            'edit' => Pages\EditEducation::route('/{record}/edit'),
        ];
    }
}