<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalEventResource\Pages;
use App\Models\Personal\PersonalEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalEventResource extends Resource
{
    protected static ?string $model = PersonalEvent::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Productivity';
    protected static ?string $navigationLabel = 'Calendar & Events';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Event')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->columnSpanFull(),
                    Forms\Components\Select::make('category')->options([
                        'kuliah' => 'Kuliah', 'kerja' => 'Kerja', 'freelance' => 'Freelance',
                        'skripsi' => 'Skripsi', 'lomba' => 'Lomba', 'olahraga' => 'Olahraga',
                        'belajar' => 'Belajar', 'ibadah' => 'Ibadah',
                        'pembayaran' => 'Pembayaran', 'perjalanan' => 'Perjalanan',
                        'deadline' => 'Deadline', 'agenda_pribadi' => 'Agenda Pribadi',
                    ])->required(),
                    Forms\Components\DateTimePicker::make('start_at')->required(),
                    Forms\Components\DateTimePicker::make('end_at'),
                    Forms\Components\Toggle::make('all_day'),
                    Forms\Components\TextInput::make('location'),
                    Forms\Components\ColorPicker::make('color_hex')->default('#E88A43'),
                    Forms\Components\Toggle::make('is_recurring'),
                    Forms\Components\Select::make('recurrence_rule')->options([
                        'daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan',
                    ])->nullable(),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('start_at')->dateTime()->sortable(),
            Tables\Columns\TextColumn::make('end_at')->dateTime(),
            Tables\Columns\TextColumn::make('location'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('category')->options([
                'kuliah' => 'Kuliah', 'kerja' => 'Kerja', 'freelance' => 'Freelance',
                'skripsi' => 'Skripsi', 'lomba' => 'Lomba', 'olahraga' => 'Olahraga',
                'belajar' => 'Belajar', 'ibadah' => 'Ibadah',
                'pembayaran' => 'Pembayaran', 'perjalanan' => 'Perjalanan',
                'deadline' => 'Deadline', 'agenda_pribadi' => 'Agenda Pribadi',
            ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ])
        ->defaultSort('start_at', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalEvents::route('/'),
            'create' => Pages\CreatePersonalEvent::route('/create'),
            'edit' => Pages\EditPersonalEvent::route('/{record}/edit'),
        ];
    }
}