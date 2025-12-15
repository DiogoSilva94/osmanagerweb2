<?php

namespace App\Filament\Resources\OrdemServicos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrdemServicoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nome')
                    ->required(),
                TextInput::make('tecnico_nome')
                ->required(),
                Textarea::make('descricao')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('status')
                ->required(),
                DatePicker::make('data_abertura'),
                DatePicker::make('data_conclusao'),
                Textarea::make('solucao')
                    ->columnSpanFull(),
                Textarea::make('observacoes')
                    ->columnSpanFull(),
            ]);
    }
}
