<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 🧑‍💼 Full name
                TextColumn::make('name')
                    ->label('Full Name')
                    ->searchable()
                    ->sortable(),

                // 📧 Email
                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->sortable(),

                // 🛡️ Roles badges
                BadgeColumn::make('roles.name')
                    ->label('Roles')
                    ->getStateUsing(fn($record) => $record->roles->pluck('name')->toArray())
                    ->colors([
                        'danger' => fn($state): bool => in_array('superadmin', (array) $state),
                        'warning' => fn($state): bool => in_array('admin', (array) $state),
                        'info' => fn($state): bool => in_array('superuser', (array) $state),
                        'success' => fn($state): bool => in_array('user', (array) $state),
                    ])
                    ->formatStateUsing(fn($state) => implode(', ', (array) $state) ?: 'No Role')
                    ->icons([
                        'heroicon-o-shield-check' => fn($state) => !empty($state),
                    ])
                    ->iconPosition('before'),

                // 👔 Linked Employee
                TextColumn::make('employee.name')
                    ->label('Linked Employee')
                    ->sortable()
                    ->toggleable(),

                // 🕓 Created / Updated
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->defaultSort('name');
    }
}
