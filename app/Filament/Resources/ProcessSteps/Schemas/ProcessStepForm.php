<?php

namespace App\Filament\Resources\ProcessSteps\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProcessStepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Process Timeline Step')
                    ->description('Displayed in Homepage Section 7 and the /process timeline page.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('step_label')
                                ->label('Step Label')
                                ->placeholder('e.g. STEP 01'),
                            TextInput::make('title')
                                ->required(),
                        ]),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Timeline Photo (/process page)')
                            ->image()
                            ->disk('public')
                            ->directory('process')
                            ->columnSpanFull(),
                        Grid::make(2)->schema([
                            TextInput::make('sort_order')
                                ->required()
                                ->numeric()
                                ->default(0),
                            Toggle::make('is_active')
                                ->label('Visible on Website')
                                ->default(true)
                                ->required(),
                        ]),
                    ]),
            ]);
    }
}
