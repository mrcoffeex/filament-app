<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student Information')
                    ->description('This section contains the student information.')
                    ->schema([
                        TextEntry::make('id_number')
                            ->label('ID Number')
                            ->badge(),
                        TextEntry::make('name')
                            ->label('Name'),
                        TextEntry::make('gender')
                            ->label('Gender'),
                        TextEntry::make('year_level')
                            ->label('Year Level')
                            ->badge(),
                        TextEntry::make('course')
                            ->label('Course')
                            ->badge()
                            ->color('info'),
                    ]),
            ]);
    }
}
