<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BudgetLineResource\Pages;
use App\Models\BudgetLine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BudgetLineResource extends Resource
{
    protected static ?string $model = BudgetLine::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Budget';

    protected static ?string $modelLabel = 'Budget Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('envelope')->label('Envelope')->required()->maxLength(180),
                Forms\Components\TextInput::make('planned')->label('Planned')->numeric(),
                Forms\Components\TextInput::make('spent')->label('Spent')->numeric(),
                Forms\Components\TextInput::make('month')->label('Month')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('envelope')->label('Envelope')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('planned')->label('Planned')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('spent')->label('Spent')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('month')->label('Month')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
