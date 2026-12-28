<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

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
                    Forms\Components\TextInput::make('title')
                        ->required()->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name', fn ($query) => $query->where('type', 'portfolio'))
                        ->searchable()->preload(),
                    Forms\Components\DatePicker::make('project_date'),
                    Forms\Components\TextInput::make('role'),
                    Forms\Components\TextInput::make('client'),
                    Forms\Components\TextInput::make('subtitle')->columnSpanFull(),
                    Forms\Components\Textarea::make('short_description')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Content')
                ->collapsible()
                ->schema([
                    Forms\Components\Textarea::make('description')->rows(4)->columnSpanFull(),
                    Forms\Components\Textarea::make('background')->rows(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('objective')->rows(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('creative_process')->rows(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('challenges')->rows(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('tools_technology')->rows(2)->columnSpanFull(),
                    Forms\Components\Textarea::make('final_result')->rows(3)->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Media')
                ->columns(2)
                ->schema([
                    Forms\Components\FileUpload::make('cover_image')
                        ->image()->directory('projects/cover')->visibility('public'),
                    Forms\Components\TextInput::make('cover_alt'),
                ]),

            Forms\Components\Section::make('Link')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('video_url')->label('Video (YouTube/Vimeo)')->url()->maxLength(255),
                    Forms\Components\TextInput::make('demo_url')->label('Demo / prototipe')->url()->maxLength(255),
                    Forms\Components\TextInput::make('repo_url')->label('GitHub')->url()->maxLength(255),
                ]),

            Forms\Components\Section::make('Relations')
                ->schema([
                    Forms\Components\Select::make('skills')
                        ->relationship('skills', 'name')
                        ->multiple()->preload(),
                    Forms\Components\Repeater::make('images')
                        ->relationship('images')
                        ->schema([
                            Forms\Components\FileUpload::make('image_path')
                                ->image()->directory('projects/gallery')->visibility('public')->required(),
                            Forms\Components\TextInput::make('alt_text'),
                            Forms\Components\TextInput::make('caption'),
                            Forms\Components\TextInput::make('display_order')->numeric()->default(0),
                        ])
                        ->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Publishing')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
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
        return $table->columns([
            Tables\Columns\ImageColumn::make('cover_image')->disk('public')->label('Cover'),
            Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category.name')->sortable(),
            Tables\Columns\TextColumn::make('status')->badge()
                ->colors(['draft' => 'gray', 'published' => 'success', 'archived' => 'warning']),
            Tables\Columns\IconColumn::make('is_featured')->boolean(),
            Tables\Columns\TextColumn::make('project_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('display_order')->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']),
            Tables\Filters\SelectFilter::make('category_id')->relationship('category', 'name'),
            Tables\Filters\TernaryFilter::make('is_featured'),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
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