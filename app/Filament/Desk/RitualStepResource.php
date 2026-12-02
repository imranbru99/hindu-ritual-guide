<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RitualStepResource\Pages;
use App\Models\RitualStep;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RitualStepResource extends Resource
{
    protected static ?string $model = RitualStep::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Rituals';

    protected static ?string $modelLabel = 'Hindu Ritual Guide';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('step_name')->label('Step')->required()->maxLength(180),
                Forms\Components\Select::make('samskara')->label('Samskara')->options(['namakarana' => 'Namakarana', 'annaprashana' => 'Annaprashana', 'upanayana' => 'Upanayana', 'vivaha' => 'Vivaha', 'antyeshti' => 'Antyeshti'])->required(),
                Forms\Components\DatePicker::make('done_on')->label('Done'),
                Forms\Components\TextInput::make('performer')->label('Performer')->required()->maxLength(180),
                Forms\Components\Toggle::make('completed')->label('Completed'),
                Forms\Components\TextInput::make('family_name')->label('Family')->required()->maxLength(180),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('step_name')->label('Step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('samskara')->label('Samskara')->badge()->searchable(),
                Tables\Columns\TextColumn::make('done_on')->label('Done')->date()->sortable(),
                Tables\Columns\TextColumn::make('performer')->label('Performer')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('completed')->label('Completed')->boolean(),
                Tables\Columns\TextColumn::make('family_name')->label('Family')->searchable()->sortable(),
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
