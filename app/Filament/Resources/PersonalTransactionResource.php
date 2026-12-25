<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalTransactionResource\Pages;
use App\Models\Personal\PersonalTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalTransactionResource extends Resource
{
    protected static ?string $model = PersonalTransaction::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Personal Finance';
    protected static ?string $navigationLabel = 'Transactions';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Transaction')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('type')->options([
                        'income' => 'Pemasukan', 'expense' => 'Pengeluaran',
                    ])->required()->live(),
                    Forms\Components\TextInput::make('title')->required()->columnSpanFull(),
                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name',
                            fn ($query, $get) => $query->where('type', $get('type')))
                        ->searchable()->preload(),
                    Forms\Components\TextInput::make('amount')->required()->numeric()->prefix('Rp '),
                    Forms\Components\DatePicker::make('transaction_date')->required()->default(now()),
                    Forms\Components\Select::make('payment_method')->options([
                        'cash' => 'Cash', 'transfer' => 'Transfer Bank',
                        'ewallet' => 'E-Wallet', 'other' => 'Lainnya',
                    ]),
                    Forms\Components\TextInput::make('reference'),
                    Forms\Components\Textarea::make('description')->columnSpanFull(),
                    Forms\Components\Toggle::make('is_recurring'),
                    Forms\Components\Select::make('recurrence_rule')->options([
                        'daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan',
                    ])->nullable(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('transaction_date')->date()->sortable(),
            Tables\Columns\TextColumn::make('title')->searchable()->limit(40),
            Tables\Columns\TextColumn::make('category.name')->badge(),
            Tables\Columns\TextColumn::make('type')->badge()->colors(['income' => 'success', 'expense' => 'danger']),
            Tables\Columns\TextColumn::make('amount')
                ->money('IDR', locale: 'id')->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('type')->options(['income' => 'Income', 'expense' => 'Expense']),
            Tables\Filters\SelectFilter::make('category_id')->relationship('category', 'name'),
        ])
        ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
        ->defaultSort('transaction_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPersonalTransactions::route('/'),
            'create' => Pages\CreatePersonalTransaction::route('/create'),
            'edit' => Pages\EditPersonalTransaction::route('/{record}/edit'),
        ];
    }
}