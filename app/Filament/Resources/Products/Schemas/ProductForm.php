<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Information')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('number_label')
                                ->label('Collection Number')
                                ->placeholder('e.g. 01'),
                            TextInput::make('category')
                                ->label('Category')
                                ->placeholder('e.g. Kitchens, Wardrobes, Surfaces, Bathrooms'),
                            TextInput::make('title')
                                ->required()
                                ->columnSpan(2),
                            TextInput::make('badge_label')
                                ->label('Ribbon Badge (optional)')
                                ->placeholder('e.g. NEW, FEATURED'),
                            TextInput::make('sort_order')
                                ->required()
                                ->numeric()
                                ->default(0),
                        ]),
                        FileUpload::make('image')
                            ->label('Product Showcase Image')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Short Summary (Homepage & Catalog Card)')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('details')
                            ->label('Editorial Overview (Product Detail Page)')
                            ->rows(4)
                            ->columnSpanFull(),
                        Grid::make(2)->schema([
                            Toggle::make('is_active')
                                ->label('Visible on Website')
                                ->default(true)
                                ->required(),
                            Toggle::make('featured')
                                ->label('Highlight with Gold Ribbon')
                                ->default(false)
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
