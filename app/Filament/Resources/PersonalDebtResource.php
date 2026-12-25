<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalDebtResource\Pages;
use App\Models\Personal\PersonalDebt;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalDebtResource extends Resource
{
    protected static ?string $model = PersonalDebt::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationGroup = 'Personal Finance';
    protected static ?string $navigationLabel = 'Debts';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Debt')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')->required()->columnSpanFull(),
                    Forms\Components\TextInput::make('creditor'),
                    Forms\Components\TextInput::make('total_amount')->required()->numeric()->prefix('Rp '),
                    Forms\Components\TextInput::make('paid_amount')->numeric()->prefix('Rp ')->default(0),
                    Forms\Components\DatePicker::make('due_date'),
                    Forms\Components\TextInput::make('installment_count')->numeric()->label('Jumlah Cicilan'),
                    Forms\Components\TextInput::make('installment_amount')->numeric()->prefix('Rp '),
                    Forms\Components\Select::make('status')->options([
                        'active' => 'Aktif', 'paid' => 'Lunas', 'overdue' => 'Terlambat',
                    ])->default('active')->required(),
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
                            Forms\Components\Textarea::make('notes'),
                        ])->collapsible()->defaultItems(0)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->limit(40),
            Tables\Columns\TextColumn::make('creditor')->limit(20),
            Tables\Columns\TextColumn::make('total_amount')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('paid_amount')->money('IDR', locale: 'id'),
            Tables\Columns\TextColumn::make('progress_percent')->label('Progress')->suffix('%')
                ->getStateUsing(fn (PersonalDebt $r) => $r->progress_percent),
            Tables\Columns\TextColumn::make('due_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('status')->badge()
                ->colors(['active' => 'info', 'paid' => 'success', 'overdue' => 'danger']),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->defaultSort('due_date', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalDebts::route('/'),
            'create' => Pages\CreatePersonalDebt::route('/create'),
            'edit' => Pages\EditPersonalDebt::route('/{record}/edit'),
        ];
    }
}