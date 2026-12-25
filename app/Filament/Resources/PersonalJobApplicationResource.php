<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalJobApplicationResource\Pages;
use App\Models\Personal\PersonalJobApplication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalJobApplicationResource extends Resource
{
    protected static ?string $model = PersonalJobApplication::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Freelance & Career';
    protected static ?string $navigationLabel = 'Job Applications';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Application')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('company')->required(),
                    Forms\Components\TextInput::make('position')->required(),
                    Forms\Components\TextInput::make('location'),
                    Forms\Components\Select::make('job_type')->options([
                        'full_time' => 'Full Time', 'internship' => 'Magang',
                        'part_time' => 'Part Time', 'freelance' => 'Freelance', 'contract' => 'Kontrak',
                    ]),
                    Forms\Components\Select::make('source')->options([
                        'linkedin' => 'LinkedIn', 'glints' => 'Glints',
                        'jobstreet' => 'JobStreet', 'referral' => 'Referral',
                        'instagram' => 'Instagram', 'other' => 'Lainnya',
                    ]),
                    Forms\Components\TextInput::make('application_url')->url(),
                    Forms\Components\DatePicker::make('applied_at'),
                    Forms\Components\DatePicker::make('deadline'),
                    Forms\Components\Select::make('status')->options([
                        'saved' => 'Disimpan',
                        'applied' => 'Dilamar',
                        'screening' => 'Screening',
                        'interview' => 'Interview',
                        'offered' => 'Ditawari',
                        'rejected' => 'Ditolak',
                        'accepted' => 'Diterima',
                        'withdrawn' => 'Ditarik',
                    ])->default('saved')->required(),
                    Forms\Components\TextInput::make('salary_range'),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('company')->searchable(),
            Tables\Columns\TextColumn::make('position')->searchable(),
            Tables\Columns\TextColumn::make('job_type')->badge(),
            Tables\Columns\TextColumn::make('applied_at')->date()->sortable(),
            Tables\Columns\TextColumn::make('deadline')->date(),
            Tables\Columns\TextColumn::make('status')->badge()
                ->colors([
                    'saved' => 'gray', 'applied' => 'info', 'screening' => 'info',
                    'interview' => 'warning', 'offered' => 'success',
                    'rejected' => 'danger', 'accepted' => 'success', 'withdrawn' => 'gray',
                ]),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options([
                'saved' => 'Disimpan', 'applied' => 'Dilamar', 'screening' => 'Screening',
                'interview' => 'Interview', 'offered' => 'Ditawari',
                'rejected' => 'Ditolak', 'accepted' => 'Diterima', 'withdrawn' => 'Ditarik',
            ]),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('applied_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalJobApplications::route('/'),
            'create' => Pages\CreatePersonalJobApplication::route('/create'),
            'edit' => Pages\EditPersonalJobApplication::route('/{record}/edit'),
        ];
    }
}