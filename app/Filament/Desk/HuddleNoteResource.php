<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HuddleNoteResource\Pages;
use App\Models\HuddleNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HuddleNoteResource extends Resource
{
    protected static ?string $model = HuddleNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Huddles';

    protected static ?string $modelLabel = 'Team Collaboration';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('decision')->label('Decision')->required()->maxLength(180),
                Forms\Components\TextInput::make('who')->label('Who')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\Textarea::make('detail')->label('Detail')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('decision')->label('Decision')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('who')->label('Who')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('detail')->label('Detail')->limit(40)->toggleable(),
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
