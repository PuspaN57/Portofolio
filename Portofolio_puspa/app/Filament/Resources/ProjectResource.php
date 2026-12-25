<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Portfolio';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Basic')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->maxLength(255),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name')
                        ->searchable()->preload(),
                    Forms\Components\DatePicker::make('project_date'),
                    Forms\Components\TextInput::make('role'),
                    Forms\Components\TextInput::make('client'),
                    Forms\Components\TextInput::make('subtitle')->columnSpanFull(),
                    Forms\Components\Textarea::make('short_description')->columnSpanFull(),
                ]),
            Forms\Components\Section::make('Content')
                ->schema([
                    Forms\Components\RichEditor::make('description')->columnSpanFull(),
                    Forms\Components\Textarea::make('background')->columnSpanFull(),
                    Forms\Components\Textarea::make('objective')->columnSpanFull(),
                    Forms\Components\Textarea::make('creative_process')->columnSpanFull(),
                    Forms\Components\Textarea::make('challenges')->columnSpanFull(),
                    Forms\Components\Textarea::make('tools_technology')->columnSpanFull(),
                    Forms\Components\Textarea::make('final_result')->columnSpanFull(),
                ]),
            Forms\Components\Section::make('Media & Meta')
                ->columns(2)
                ->schema([
                    Forms\Components\FileUpload::make('cover_image')
                        ->image()->directory('projects/cover')->visibility('public'),
                    Forms\Components\TextInput::make('cover_alt'),
                    Forms\Components\Select::make('status')
                        ->options(['draft' => 'Draft','published' => 'Published','archived' => 'Archived'])
                        ->default('draft')->required(),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\TextInput::make('display_order')->numeric()->default(0),
                    Forms\Components\TextInput::make('meta_title')->columnSpanFull(),
                    Forms\Components\Textarea::make('meta_description')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')->disk('public'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->colors(['draft' => 'gray','published' => 'success','archived' => 'warning']),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
                Tables\Columns\TextColumn::make('display_order')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(['draft' => 'Draft','published' => 'Published','archived' => 'Archived']),
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name'),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}