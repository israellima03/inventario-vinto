<?php

namespace App\Filament\Resources\Bienes;

use App\Filament\Resources\Bienes\Pages\CreateBien;
use App\Filament\Resources\Bienes\Pages\EditBien;
use App\Filament\Resources\Bienes\Pages\ListBienes;
use App\Filament\Resources\Bienes\Pages\ViewBien;
use App\Filament\Resources\Bienes\Schemas\BienForm;
use App\Filament\Resources\Bienes\Schemas\BienInfolist;
use App\Filament\Resources\Bienes\Tables\BienesTable;
use App\Models\Bien;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BienResource extends Resource
{
    protected static ?string $model = Bien::class;

    protected static ?string $modelLabel = 'bien';

    protected static ?string $pluralModelLabel = 'bienes';

    protected static ?string $slug = 'bienes';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static string|UnitEnum|null $navigationGroup = 'Inventario';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'codigo';

    public static function form(Schema $schema): Schema
    {
        return BienForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BienInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BienesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('lote');
    }

    // Los bienes no se borran: más adelante se darán de baja
    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBienes::route('/'),
            'create' => CreateBien::route('/registrar'),
            'view' => ViewBien::route('/{record}'),
            'edit' => EditBien::route('/{record}/editar'),
        ];
    }
}