<?php

namespace App\Filament\Books;

use App\Filament\Books\ConvenienceStoreOpsDiaryResource\Pages;
use App\Models\ConvenienceStoreOpsDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConvenienceStoreOpsDiaryResource extends Resource
{
    protected static ?string $model = ConvenienceStoreOpsDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Nimbushall';

    protected static ?string $modelLabel = 'Diary · Nimbushall';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('witness_name')->label('Witness')->required()->maxLength(180),
                Forms\Components\TextInput::make('cost_impact')->label('Cost impact')->numeric(),
                Forms\Components\TextInput::make('next_step')->label('Next step')->required()->maxLength(180),
                Forms\Components\Textarea::make('diary_note')->label('Extra note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('follow_up_on')->label('Follow up'),
                Forms\Components\Select::make('severity')->label('Severity')->options(['info' => 'Info', 'watch' => 'Watch', 'act' => 'Act', 'stop' => 'Stop'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('witness_name')->label('Witness')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cost_impact')->label('Cost impact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_step')->label('Next step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('diary_note')->label('Extra note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('follow_up_on')->label('Follow up')->date()->sortable(),
                Tables\Columns\TextColumn::make('severity')->label('Severity')->badge()->searchable(),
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
