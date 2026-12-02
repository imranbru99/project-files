<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ProjectFileResource\Pages;
use App\Models\ProjectFile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectFileResource extends Resource
{
    protected static ?string $model = ProjectFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Files';

    protected static ?string $modelLabel = 'Project Files';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('project')->label('Project')->required()->maxLength(180),
                Forms\Components\TextInput::make('file_name')->label('File')->required()->maxLength(180),
                Forms\Components\TextInput::make('version')->label('Version')->required()->maxLength(180),
                Forms\Components\TextInput::make('uploader')->label('Uploaded by')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project')->label('Project')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('file_name')->label('File')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('version')->label('Version')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('uploader')->label('Uploaded by')->searchable()->sortable(),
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
