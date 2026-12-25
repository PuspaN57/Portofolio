<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalTaskResource\Pages;
use App\Models\Personal\PersonalTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalTaskResource extends Resource
{
    protected static ?string $model = PersonalTask::class;
    protected static ?string $navigationIcon = 'heroicon-o-check-circle';
    protected static ?string $navigationGroup = 'Productivity';
    protected static ?string $navigationLabel = 'Tasks';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Task')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->columnSpanFull(),
                    Forms\Components\Select::make('category')->options([
                        'kerja' => 'Kerja', 'kuliah' => 'Kuliah', 'skripsi' => 'Skripsi',
                        'freelance' => 'Freelance', 'pribadi' => 'Pribadi', 'lomba' => 'Lomba',
                        'ibadah' => 'Ibadah', 'olahraga' => 'Olahraga', 'belajar' => 'Belajar',
                    ]),
                    Forms\Components\Select::make('priority')->options([
                        1 => '1 — Urgent', 2 => '2', 3 => '3 — Sedang', 4 => '4', 5 => '5 — Rendah',
                    ])->default(3)->required(),
                    Forms\Components\DatePicker::make('start_date'),
                    Forms\Components\DatePicker::make('deadline'),
                    Forms\Components\Select::make('status')->options([
                        'not_started' => 'Belum Dimulai',
                        'in_progress' => 'Sedang Dikerjakan',
                        'pending' => 'Tertunda',
                        'done' => 'Selesai',
                    ])->default('not_started')->required(),
                    Forms\Components\TextInput::make('progress_percent')->numeric()->minValue(0)->maxValue(100)->suffix('%')->default(0),
                    Forms\Components\Toggle::make('is_recurring'),
                    Forms\Components\Select::make('recurrence_rule')->options([
                        'daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan',
                    ])->nullable(),
                    Forms\Components\DatePicker::make('recurrence_end'),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Subtasks')
                ->schema([
                    Forms\Components\Repeater::make('subtasks')
                        ->relationship('subtasks')
                        ->schema([
                            Forms\Components\TextInput::make('title')->required(),
                            Forms\Components\Toggle::make('is_done'),
                            Forms\Components\TextInput::make('display_order')->numeric()->default(0),
                        ])
                        ->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Attachments')
                ->schema([
                    Forms\Components\Repeater::make('attachments')
                        ->relationship('attachments')
                        ->schema([
                            Forms\Components\FileUpload::make('file_path')
                                ->directory('tasks')->visibility('private')->required(),
                            Forms\Components\TextInput::make('file_name')->required(),
                            Forms\Components\TextInput::make('mime_type'),
                            Forms\Components\TextInput::make('file_size')->numeric(),
                        ])
                        ->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable()->sortable()->limit(50),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('deadline')->date()->sortable(),
            Tables\Columns\TextColumn::make('priority')->badge()
                ->colors([1 => 'danger', 2 => 'warning', 3 => 'info', 4 => 'gray', 5 => 'gray']),
            Tables\Columns\TextColumn::make('status')->badge()
                ->colors([
                    'not_started' => 'gray', 'in_progress' => 'info',
                    'pending' => 'warning', 'done' => 'success',
                ]),
            Tables\Columns\TextColumn::make('progress_percent')->suffix('%')->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options([
                'not_started' => 'Belum', 'in_progress' => 'Dikerjakan',
                'pending' => 'Tertunda', 'done' => 'Selesai',
            ]),
            Tables\Filters\SelectFilter::make('category')->options([
                'kerja' => 'Kerja', 'kuliah' => 'Kuliah', 'skripsi' => 'Skripsi',
                'freelance' => 'Freelance', 'pribadi' => 'Pribadi', 'lomba' => 'Lomba',
                'ibadah' => 'Ibadah', 'olahraga' => 'Olahraga', 'belajar' => 'Belajar',
            ]),
            Tables\Filters\SelectFilter::make('priority')->options([
                1 => '1 — Urgent', 2 => '2', 3 => '3 — Sedang', 4 => '4', 5 => '5 — Rendah',
            ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ])
        ->defaultSort('deadline', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalTasks::route('/'),
            'create' => Pages\CreatePersonalTask::route('/create'),
            'edit' => Pages\EditPersonalTask::route('/{record}/edit'),
        ];
    }
}