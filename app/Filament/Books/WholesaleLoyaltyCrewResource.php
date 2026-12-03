<?php

namespace App\Filament\Books;

use App\Filament\Books\WholesaleLoyaltyCrewResource\Pages;
use App\Models\WholesaleLoyaltyCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WholesaleLoyaltyCrewResource extends Resource
{
    protected static ?string $model = WholesaleLoyaltyCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Taipei';

    protected static ?string $modelLabel = 'Crew · Taipei';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\DatePicker::make('hired_on')->label('Hired'),
                Forms\Components\TextInput::make('hours_week')->label('Hours this week')->numeric(),
                Forms\Components\TextInput::make('skill_name')->label('Skill')->required()->maxLength(180),
                Forms\Components\Toggle::make('overtime_ok')->label('Overtime ok'),
                Forms\Components\TextInput::make('hourly_rate')->label('Hourly rate')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hired_on')->label('Hired')->date()->sortable(),
                Tables\Columns\TextColumn::make('hours_week')->label('Hours this week')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('skill_name')->label('Skill')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('overtime_ok')->label('Overtime ok')->boolean(),
                Tables\Columns\TextColumn::make('hourly_rate')->label('Hourly rate')->searchable()->sortable(),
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
