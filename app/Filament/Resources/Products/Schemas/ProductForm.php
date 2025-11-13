<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Enter product name')
                    ->columnSpan(1),
                    
                TextInput::make('sku')
                    ->label('SKU')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->placeholder('Enter product SKU')
                    ->columnSpan(1),
                    
                Textarea::make('description')
                    ->rows(4)
                    ->placeholder('Enter product description')
                    ->columnSpanFull(),
                    
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0)
                    ->step(0.01)
                    ->placeholder('0.00')
                    ->columnSpan(1),
                    
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->placeholder('0')
                    ->columnSpan(1),
                    
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->helperText('Set product visibility in store')
                    ->columnSpan(1),
                    
                FileUpload::make('image')
                    ->image()
                    ->imageEditor()
                    ->directory('products')
                    ->maxSize(2048)
                    ->helperText('Upload product image (Max: 2MB)')
                    ->columnSpanFull(),
            ]);
    }
}
