<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Full Name'),

                TextEntry::make('email')
                    ->label('Email Address'),

                // 🛡️ Roles (Spatie)
                TextEntry::make('roles.name')
                    ->label('Roles')
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : ($state ?? 'No Role')),

                TextEntry::make('employee.name')
                    ->label('Linked Employee')
                    ->placeholder('—'),

                TextEntry::make('created_at')
                    ->label('Created At')
                    ->dateTime('d/m/Y H:i'),

                TextEntry::make('updated_at')
                    ->label('Updated At')
                    ->dateTime('d/m/Y H:i'),
            ]);
    }
}
