<?php

namespace App\Filament\Resources\OrdemServicos;

use App\Filament\Resources\OrdemServicos\Pages\CreateOrdemServico;
use App\Filament\Resources\OrdemServicos\Pages\EditOrdemServico;
use App\Filament\Resources\OrdemServicos\Pages\ListOrdemServicos;
use App\Filament\Resources\OrdemServicos\Schemas\OrdemServicoForm;
use App\Filament\Resources\OrdemServicos\Tables\OrdemServicosTable;
use App\Models\OrdemServico;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrdemServicoResource extends Resource
{
    protected static ?string $model = OrdemServico::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'codigo_os';

    public static function form(Schema $schema): Schema
    {
        return OrdemServicoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrdemServicosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrdemServicos::route('/'),
            'create' => CreateOrdemServico::route('/create'),
            'edit' => EditOrdemServico::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
