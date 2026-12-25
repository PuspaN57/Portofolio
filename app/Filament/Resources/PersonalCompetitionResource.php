<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalCompetitionResource\Pages;
use App\Models\Personal\PersonalCompetition;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalCompetitionResource extends Resource
{
    protected static ?string $model = PersonalCompetition::class;
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationGroup = 'Productivity';
    protected static ?string $navigationLabel = 'Competitions';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Competition')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')->required()->columnSpanFull(),
                    Forms\Components\TextInput::make('organizer'),
                    Forms\Components\TextInput::make('category'),
                    Forms\Components\TextInput::make('registration_url')->url(),
                    Forms\Components\TextInput::make('registration_fee')->numeric()->prefix('Rp '),
                    Forms\Components\DatePicker::make('registration_open'),
                    Forms\Components\DatePicker::make('registration_deadline'),
                    Forms\Components\DatePicker::make('submission_deadline'),
                    Forms\Components\DatePicker::make('event_start'),
                    Forms\Components\DatePicker::make('event_end'),
                    Forms\Components\Select::make('status')->options([
                        'discovered' => 'Baru Ditemukan',
                        'considering' => 'Sedang Dipertimbangkan',
                        'will_join' => 'Akan Diikuti',
                        'registered' => 'Sudah Mendaftar',
                        'working' => 'Sedang Mengerjakan',
                        'submitted' => 'Sudah Dikumpulkan',
                        'waiting_result' => 'Menunggu Hasil',
                        'won' => 'Menang',
                        'completed' => 'Selesai',
                        'skipped' => 'Dilewati',
                    ])->default('discovered')->required(),
                    Forms\Components\TextInput::make('prep_progress')->numeric()->minValue(0)->maxValue(100)->suffix('%')->default(0),
                    Forms\Components\Textarea::make('requirements')->columnSpanFull(),
                    Forms\Components\TextInput::make('prize')->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                    Forms\Components\Textarea::make('result_notes')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Documents')
                ->schema([
                    Forms\Components\Repeater::make('documents')
                        ->relationship('documents')
                        ->schema([
                            Forms\Components\FileUpload::make('file_path')
                                ->directory('competitions')->visibility('private')->required(),
                            Forms\Components\TextInput::make('file_name')->required(),
                            Forms\Components\TextInput::make('label'),
                        ])
                        ->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->limit(40),
            Tables\Columns\TextColumn::make('organizer')->limit(20),
            Tables\Columns\TextColumn::make('submission_deadline')->date()->sortable(),
            Tables\Columns\TextColumn::make('status')->badge()
                ->colors([
                    'discovered' => 'gray', 'considering' => 'info', 'will_join' => 'info',
                    'registered' => 'primary', 'working' => 'warning', 'submitted' => 'info',
                    'waiting_result' => 'warning', 'won' => 'success',
                    'completed' => 'success', 'skipped' => 'danger',
                ]),
            Tables\Columns\TextColumn::make('prep_progress')->suffix('%')->sortable(),
            Tables\Columns\TextColumn::make('days_to_submission')
                ->label('Sisa Hari')
                ->getStateUsing(fn (PersonalCompetition $record) => $record->days_to_submission ?? '—'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options([
                'discovered' => 'Baru Ditemukan', 'considering' => 'Dipertimbangkan',
                'will_join' => 'Akan Diikuti', 'registered' => 'Mendaftar',
                'working' => 'Mengerjakan', 'submitted' => 'Dikumpulkan',
                'waiting_result' => 'Menunggu Hasil', 'won' => 'Menang',
                'completed' => 'Selesai', 'skipped' => 'Dilewati',
            ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
        ])
        ->defaultSort('submission_deadline', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalCompetitions::route('/'),
            'create' => Pages\CreatePersonalCompetition::route('/create'),
            'edit' => Pages\EditPersonalCompetition::route('/{record}/edit'),
        ];
    }
}