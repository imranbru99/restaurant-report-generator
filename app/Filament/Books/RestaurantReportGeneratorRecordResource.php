<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantReportGeneratorRecordResource\Pages;
use App\Models\RestaurantReportGeneratorRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantReportGeneratorRecordResource extends Resource
{
    protected static ?string $model = RestaurantReportGeneratorRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Restaurant Report Generator';

    protected static ?string $modelLabel = 'Restaurant Report Generator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
                Forms\Components\TextInput::make('cover_count')->label('Covers')->numeric(),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cover_count')->label('Covers')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
