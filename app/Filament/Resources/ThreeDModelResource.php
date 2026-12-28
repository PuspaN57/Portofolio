<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ThreeDModelResource\Pages;
use App\Models\ThreeDModel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ThreeDModelResource extends Resource
{
    protected static ?string $model = ThreeDModel::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Portfolio';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Model')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name')
                        ->searchable()->preload()
                        ->helperText('Pilih kategori dari Categories yang sudah ada.'),
                    Forms\Components\Select::make('modelable_id')
                        ->label('Tampilkan di proyek')
                        ->options(fn () => \App\Models\Project::orderBy('title')->pluck('title', 'id'))
                        ->searchable(),
                    Forms\Components\FileUpload::make('file_path')
                        ->label('File GLB / GLTF')
                        ->disk('models')
                        ->directory('')
                        ->acceptedFileTypes(['model/gltf-binary', 'model/gltf+json', 'application/octet-stream', 'application/json', 'text/plain'])
                        ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                            if ($value instanceof \Illuminate\Http\UploadedFile
                                && ! in_array(strtolower($value->getClientOriginalExtension()), ['glb', 'gltf'])) {
                                $fail('File harus .glb atau .gltf.');
                            }
                        })
                        ->maxSize(51200) // 50MB
                        ->required()
                        ->helperText('Upload .glb (disarankan) atau .gltf. Maks 50MB. File disimpan PRIVAT, tidak bisa diakses publik langsung.')
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('thumbnail_path')
                        ->label('Thumbnail (fallback WebGL)')
                        ->disk('public')
                        ->directory('models/thumbnails')
                        ->image()
                        ->imagePreviewHeight('150')
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\TextInput::make('polygon_count'),
                    Forms\Components\Select::make('environment_settings.lighting')
                        ->label('Default Lighting')
                        ->options(['studio' => 'Studio', 'dramatic' => 'Dramatic', 'neutral' => 'Neutral'])
                        ->default('studio'),
                ]),
            Forms\Components\Section::make('Publishing')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])
                        ->default('draft')->required(),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\TextInput::make('display_order')->numeric()->default(0),
                    Forms\Components\TagsInput::make('tags')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail_path')->disk('public')->label('Thumb'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name')->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->colors(['draft' => 'gray', 'published' => 'success', 'archived' => 'warning']),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
                Tables\Columns\TextColumn::make('polygon_count'),
                Tables\Columns\TextColumn::make('display_order')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']),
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
            'index' => Pages\ListThreeDModels::route('/'),
            'create' => Pages\CreateThreeDModel::route('/create'),
            'edit' => Pages\EditThreeDModel::route('/{record}/edit'),
        ];
    }
}