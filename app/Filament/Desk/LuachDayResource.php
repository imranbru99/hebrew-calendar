<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LuachDayResource\Pages;
use App\Models\LuachDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LuachDayResource extends Resource
{
    protected static ?string $model = LuachDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Luach';

    protected static ?string $modelLabel = 'Hebrew Calendar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('civil_label')->label('Civil label')->required()->maxLength(180),
                Forms\Components\DatePicker::make('civil_on')->label('Civil date'),
                Forms\Components\TextInput::make('hebrew_date')->label('Hebrew date')->required()->maxLength(180),
                Forms\Components\TextInput::make('parasha')->label('Parasha')->required()->maxLength(180),
                Forms\Components\TextInput::make('festival')->label('Festival')->required()->maxLength(180),
                Forms\Components\TextInput::make('candle_note')->label('Candle note')->required()->maxLength(180),
                Forms\Components\Toggle::make('erev')->label('Begins at sunset'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('civil_label')->label('Civil label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('civil_on')->label('Civil date')->date()->sortable(),
                Tables\Columns\TextColumn::make('hebrew_date')->label('Hebrew date')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('parasha')->label('Parasha')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('festival')->label('Festival')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('candle_note')->label('Candle note')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('erev')->label('Begins at sunset')->boolean(),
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
