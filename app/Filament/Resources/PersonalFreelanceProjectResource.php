<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalFreelanceProjectResource\Pages;
use App\Models\Personal\PersonalFreelanceProject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalFreelanceProjectResource extends Resource
{
    protected static ?string $model = PersonalFreelanceProject::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Freelance & Career';
    protected static ?string $navigationLabel = 'Freelance Projects';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Project')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->columnSpanFull(),
                    Forms\Components\Select::make('client_id')
                        ->relationship('client', 'name')->searchable()->preload()->nullable(),
                    Forms\Components\Select::make('service_type')->options([
                        '3d_modeling' => '3D Modeling',
                        'mascot_design' => 'Mascot Design',
                        '3d_animation' => '3D Animation',
                        'illustration' => 'Illustration',
                        'character_design' => 'Character Design',
                        'web_development' => 'Web Development',
                        'other' => 'Lainnya',
                    ]),
                    Forms\Components\TextInput::make('total_price')->required()->numeric()->prefix('Rp '),
                    Forms\Components\TextInput::make('paid_amount')->numeric()->prefix('Rp ')->default(0),
                    Forms\Components\DatePicker::make('start_date'),
                    Forms\Components\DatePicker::make('deadline'),
                    Forms\Components\DatePicker::make('completed_at'),
                    Forms\Components\Select::make('status')->options([
                        'draft' => 'Draft', 'quoted' => 'Penawaran',
                        'in_progress' => 'Dikerjakan', 'review' => 'Review',
                        'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
                    ])->default('draft')->required(),
                    Forms\Components\TextInput::make('progress_percent')->numeric()->minValue(0)->maxValue(100)->suffix('%')->default(0),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Payments')
                ->schema([
                    Forms\Components\Repeater::make('payments')
                        ->relationship('payments')
                        ->schema([
                            Forms\Components\TextInput::make('amount')->required()->numeric()->prefix('Rp '),
                            Forms\Components\DatePicker::make('paid_at')->required(),
                            Forms\Components\TextInput::make('method'),
                            Forms\Components\TextInput::make('reference'),
                            Forms\Components\Textarea::make('notes'),
                        ])->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
            Tables\Columns\TextColumn::make('client.name')->label('Client')->searchable(),
            Tables\Columns\TextColumn::make('status')->badge()
                ->colors([
                    'draft' => 'gray', 'quoted' => 'info',
                    'in_progress' => 'warning', 'review' => 'warning',
                    'completed' => 'success', 'cancelled' => 'danger',
                ]),
            Tables\Columns\TextColumn::make('total_price')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('paid_amount')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('payment_progress')->label('Payment')->suffix('%')
                ->getStateUsing(fn (PersonalFreelanceProject $r) => $r->payment_progress),
            Tables\Columns\TextColumn::make('deadline')->date()->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')->options([
                'draft' => 'Draft', 'quoted' => 'Penawaran',
                'in_progress' => 'Dikerjakan', 'review' => 'Review',
                'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
            ]),
            Tables\Filters\SelectFilter::make('client_id')->relationship('client', 'name'),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('deadline', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalFreelanceProjects::route('/'),
            'create' => Pages\CreatePersonalFreelanceProject::route('/create'),
            'edit' => Pages\EditPersonalFreelanceProject::route('/{record}/edit'),
        ];
    }
}