<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalSavingsGoalResource\Pages;
use App\Models\Personal\PersonalSavingsGoal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PersonalSavingsGoalResource extends Resource
{
    protected static ?string $model = PersonalSavingsGoal::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Personal Finance';
    protected static ?string $navigationLabel = 'Savings Goals';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Savings Goal')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state).'-'.Str::random(4))),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('category')->options([
                        'emergency' => 'Dana Darurat',
                        'macbook' => 'Tabungan MacBook',
                        'long_term' => 'Tabungan Jangka Panjang',
                        'healing' => 'Dana Healing',
                        'self_development' => 'Dana Pengembangan Diri',
                        'education' => 'Dana Pendidikan',
                        'personal' => 'Dana Kebutuhan Pribadi',
                    ])->required(),
                    Forms\Components\TextInput::make('target_amount')->required()->numeric()->prefix('Rp '),
                    Forms\Components\TextInput::make('current_amount')->numeric()->prefix('Rp ')->default(0),
                    Forms\Components\DatePicker::make('target_date'),
                    Forms\Components\TextInput::make('icon'),
                    Forms\Components\ColorPicker::make('color_hex')->default('#E88A43'),
                    Forms\Components\Select::make('status')->options([
                        'active' => 'Aktif', 'achieved' => 'Tercapai',
                        'paused' => 'Dijeda', 'cancelled' => 'Dibatalkan',
                    ])->default('active')->required(),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Transactions')
                ->schema([
                    Forms\Components\Repeater::make('transactions')
                        ->relationship('transactions')
                        ->schema([
                            Forms\Components\Select::make('type')->options([
                                'deposit' => 'Setoran', 'withdrawal' => 'Penarikan',
                            ])->required()->default('deposit'),
                            Forms\Components\TextInput::make('amount')->required()->numeric()->prefix('Rp '),
                            Forms\Components\DatePicker::make('transaction_date')->required(),
                            Forms\Components\Textarea::make('notes'),
                        ])->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('category')->badge(),
            Tables\Columns\TextColumn::make('target_amount')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('current_amount')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('progress_percent')->label('Progress')->suffix('%')
                ->getStateUsing(fn (PersonalSavingsGoal $r) => $r->progress_percent)
                ->color(fn (PersonalSavingsGoal $r) => $r->progress_percent >= 100 ? 'success' : 'info'),
            Tables\Columns\TextColumn::make('target_date')->date(),
            Tables\Columns\TextColumn::make('status')->badge(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('category')->options([
                'emergency' => 'Dana Darurat', 'macbook' => 'Tabungan MacBook',
                'long_term' => 'Tabungan Jangka Panjang', 'healing' => 'Dana Healing',
                'self_development' => 'Dana Pengembangan Diri', 'education' => 'Dana Pendidikan',
                'personal' => 'Dana Kebutuhan Pribadi',
            ]),
            Tables\Filters\SelectFilter::make('status')->options([
                'active' => 'Aktif', 'achieved' => 'Tercapai',
                'paused' => 'Dijeda', 'cancelled' => 'Dibatalkan',
            ]),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalSavingsGoals::route('/'),
            'create' => Pages\CreatePersonalSavingsGoal::route('/create'),
            'edit' => Pages\EditPersonalSavingsGoal::route('/{record}/edit'),
        ];
    }
}