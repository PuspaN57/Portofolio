<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalJournalResource\Pages;
use App\Models\Personal\PersonalJournal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalJournalResource extends Resource
{
    protected static ?string $model = PersonalJournal::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Personal Growth';
    protected static ?string $navigationLabel = 'Daily Journal';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Journal')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('journal_date')->required()->default(now()),
                    Forms\Components\TextInput::make('title'),
                    Forms\Components\Select::make('mood')->options([
                        'sangat_baik' => '😄 Sangat Baik',
                        'baik' => '🙂 Baik',
                        'netral' => '😐 Netral',
                        'buruk' => '😔 Buruk',
                        'sangat_buruk' => '😢 Sangat Buruk',
                    ]),
                    Forms\Components\TextInput::make('energy_level')->numeric()->minValue(1)->maxValue(10)->suffix('/10'),
                    Forms\Components\Textarea::make('content')->rows(6)->columnSpanFull(),
                    Forms\Components\Textarea::make('gratitude')->rows(3)->columnSpanFull()->label('Hal yang Disyukuri'),
                    Forms\Components\Textarea::make('wins')->rows(3)->columnSpanFull()->label('Kemenangan Hari Ini'),
                    Forms\Components\Textarea::make('challenges')->rows(3)->columnSpanFull()->label('Tantangan'),
                    Forms\Components\Textarea::make('tomorrow_plan')->rows(3)->columnSpanFull()->label('Rencana Besok'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('journal_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
            Tables\Columns\TextColumn::make('mood')->badge()
                ->colors([
                    'sangat_baik' => 'success', 'baik' => 'info',
                    'netral' => 'gray', 'buruk' => 'warning', 'sangat_buruk' => 'danger',
                ]),
            Tables\Columns\TextColumn::make('energy_level')->suffix('/10'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('mood')->options([
                'sangat_baik' => 'Sangat Baik', 'baik' => 'Baik',
                'netral' => 'Netral', 'buruk' => 'Buruk', 'sangat_buruk' => 'Sangat Buruk',
            ]),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('journal_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalJournals::route('/'),
            'create' => Pages\CreatePersonalJournal::route('/create'),
            'edit' => Pages\EditPersonalJournal::route('/{record}/edit'),
        ];
    }
}