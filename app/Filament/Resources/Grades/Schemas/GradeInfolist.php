<?php

namespace App\Filament\Resources\Grades\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class GradeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('student.name'),
                TextEntry::make('subject')
                    ->badge(),
                TextEntry::make('grade')
                    ->badge()
                    ->numeric(),
                TextEntry::make('remarks'),
                TextEntry::make('created_at')
                    ->dateTime('M d, Y g:i A')
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime('M d, Y g:i A')
                    ->placeholder('-'),
            ]);
    }
}
