<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Content';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Article')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category')->options([
                        'behind_the_scenes' => 'Behind The Scenes',
                        'creative_process' => 'Creative Process',
                        'learning_notes' => 'Learning Notes',
                        'project_stories' => 'Project Stories',
                        'reflections' => 'Reflections',
                        'professional_development' => 'Professional Development',
                    ])->required(),
                    Forms\Components\Textarea::make('excerpt')->rows(2)->columnSpanFull(),
                    Forms\Components\Textarea::make('content')->rows(10)->columnSpanFull(),
                    Forms\Components\FileUpload::make('cover_image')->image()->directory('articles')->visibility('public'),
                    Forms\Components\TagsInput::make('tags')->columnSpanFull(),
                    Forms\Components\TextInput::make('reading_time')->numeric()->suffix('min'),
                ]),
            Forms\Components\Section::make('Publishing')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
                        ->default('draft')->required(),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\DateTimePicker::make('published_at')->default(now()),
                    Forms\Components\TextInput::make('meta_title'),
                    Forms\Components\Textarea::make('meta_description')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('cover_image')->disk('public')->label('Cover'),
            Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('status')->badge(),
            Tables\Columns\IconColumn::make('is_featured')->boolean(),
            Tables\Columns\TextColumn::make('published_at')->dateTime()->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published']),
            Tables\Filters\SelectFilter::make('category')->options([
                'behind_the_scenes' => 'Behind The Scenes',
                'creative_process' => 'Creative Process',
                'learning_notes' => 'Learning Notes',
                'project_stories' => 'Project Stories',
                'reflections' => 'Reflections',
                'professional_development' => 'Professional Development',
            ]),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('published_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}