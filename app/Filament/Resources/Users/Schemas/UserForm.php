<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // 🧑‍💼 Full Name
                TextInput::make('name')
                    ->label('Full Name')
                    ->required()
                    ->maxLength(255),

                // 📧 Email
                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->required(),

                // 🔑 Password
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $context): bool => $context === 'create')
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->maxLength(255),

                // 🧭 Linked Employee
                Select::make('employee_id')
                    ->label('Linked Employee')
                    ->relationship('employee', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                // 🛡️ Role (from Spatie Permission)
                Select::make('roles')
                    ->label('Role')
                    ->options(Role::pluck('name', 'name')->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->afterStateHydrated(function ($component, $record) {
                        if ($record) {
                            $component->state($record->roles->pluck('name')->first());
                        }
                    })
                    ->dehydrateStateUsing(function ($state, $record) {
                        if ($record) {
                            $record->syncRoles([$state]);
                        }
                        return null; // prevent Laravel from trying to save this directly in the users table
                    }),
            ]);
    }
}
