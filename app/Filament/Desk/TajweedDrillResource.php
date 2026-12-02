<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TajweedDrillResource\Pages;
use App\Models\TajweedDrill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TajweedDrillResource extends Resource
{
    protected static ?string $model = TajweedDrill::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Tajweed';

    protected static ?string $modelLabel = 'Quran Recitation Practice';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('surah_name')->label('Surah')->required()->maxLength(180),
                Forms\Components\TextInput::make('rule_name')->label('Tajweed rule')->required()->maxLength(180),
                Forms\Components\DatePicker::make('drilled_on')->label('Drilled'),
                Forms\Components\TextInput::make('teacher_name')->label('Teacher')->required()->maxLength(180),
                Forms\Components\TextInput::make('correction')->label('Correction')->required()->maxLength(180),
                Forms\Components\Toggle::make('passed')->label('Passed'),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('surah_name')->label('Surah')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rule_name')->label('Tajweed rule')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('drilled_on')->label('Drilled')->date()->sortable(),
                Tables\Columns\TextColumn::make('teacher_name')->label('Teacher')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('correction')->label('Correction')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('passed')->label('Passed')->boolean(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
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
