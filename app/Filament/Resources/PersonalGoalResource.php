<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalGoalResource\Pages;
use App\Filament\Resources\PersonalGoalResource\RelationManagers;
use App\Models\Personal\PersonalGoal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PersonalGoalResource extends Resource
{
    protected static ?string $model = PersonalGoal::class;
    protected static ?string $navigationIcon = 'heroicon-o-flag';
    protected static ?string $navigationGroup = 'Command Center';
    protected static ?string $navigationLabel = '90 Days Goals';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Goal')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state).'-'.Str::random(4))),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category')->options([
                        'career' => 'Karier & Freelance',
                        'skill_3d' => 'Pengembangan Skill 3D',
                        'blender' => 'Blender & 3D Modeling',
                        'portfolio' => 'Pengembangan Portfolio',
                        'client_hunting' => 'Pencarian Klien',
                        'competition' => 'Lomba & Kompetisi',
                        'internship' => 'Magang & Peluang Kerja',
                        'thesis' => 'Skripsi & Akademik',
                        'english' => 'Bahasa Inggris',
                        'finance' => 'Pengelolaan Keuangan',
                        'savings_macbook' => 'Tabungan MacBook',
                        'health' => 'Olahraga & Kesehatan',
                        'spiritual' => 'Ibadah & Spiritual',
                        'self_development' => 'Pengembangan Diri',
                    ])->required(),
                    Forms\Components\DatePicker::make('start_date')->required()->default(now()),
                    Forms\Components\DatePicker::make('end_date')->required(),
                    Forms\Components\Select::make('status')->options([
                        'not_started' => 'Belum Dimulai',
                        'in_progress' => 'Sedang Berjalan',
                        'achieved' => 'Tercapai',
                        'delayed' => 'Tertunda',
                        'cancelled' => 'Dibatalkan',
                    ])->default('in_progress')->required(),
                    Forms\Components\TextInput::make('target_value'),
                    Forms\Components\TextInput::make('current_value'),
                    Forms\Components\TextInput::make('unit'),
                    Forms\Components\Select::make('priority')->options([
                        1 => '1 — Paling Penting', 2 => '2', 3 => '3 — Sedang',
                        4 => '4', 5 => '5 — Rendah',
                    ])->default(3),
                    Forms\Components\Toggle::make('is_90_days_challenge')->default(true),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('start_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('end_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('status')->badge()
                ->colors([
                    'not_started' => 'gray', 'in_progress' => 'info',
                    'achieved' => 'success', 'delayed' => 'warning', 'cancelled' => 'danger',
                ]),
            Tables\Columns\TextColumn::make('progress')
                ->label('Progress')
                ->getStateUsing(fn (PersonalGoal $record) => $record->progress_percent . '%'),
            Tables\Columns\TextColumn::make('days_remaining')
                ->label('Sisa Hari')
                ->getStateUsing(fn (PersonalGoal $record) => $record->days_remaining . ' hari'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options([
                'not_started' => 'Belum Dimulai', 'in_progress' => 'Sedang Berjalan',
                'achieved' => 'Tercapai', 'delayed' => 'Tertunda', 'cancelled' => 'Dibatalkan',
            ]),
            Tables\Filters\SelectFilter::make('category')->options([
                'career' => 'Karier & Freelance', 'skill_3d' => 'Pengembangan Skill 3D',
                'blender' => 'Blender & 3D Modeling', 'portfolio' => 'Pengembangan Portfolio',
                'client_hunting' => 'Pencarian Klien', 'competition' => 'Lomba & Kompetisi',
                'internship' => 'Magang & Peluang Kerja', 'thesis' => 'Skripsi & Akademik',
                'english' => 'Bahasa Inggris', 'finance' => 'Pengelolaan Keuangan',
                'savings_macbook' => 'Tabungan MacBook', 'health' => 'Olahraga & Kesehatan',
                'spiritual' => 'Ibadah & Spiritual', 'self_development' => 'Pengembangan Diri',
            ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ])
        ->defaultSort('priority', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers\ChecklistsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalGoals::route('/'),
            'create' => Pages\CreatePersonalGoal::route('/create'),
            'edit' => Pages\EditPersonalGoal::route('/{record}/edit'),
        ];
    }
}