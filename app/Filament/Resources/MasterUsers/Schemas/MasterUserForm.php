<?php

namespace App\Filament\Resources\MasterUsers\Schemas;

use App\Models\MasterUser;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class MasterUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas & Kepegawaian')
                    ->columns(2)
                    ->schema([
                        TextInput::make('r_userID')
                            ->label('ID Karyawan (r_userID)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('firstName')
                            ->label('Nama Depan')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('lastName')
                            ->label('Nama Belakang')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('site')
                            ->label('Cabang / Site')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('departement')
                            ->label('Departemen')
                            ->required()
                            ->default('Sales')
                            ->maxLength(255),
                        TextInput::make('position')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
                Section::make('Role, Approval & Keamanan')
                    ->columns(2)
                    ->schema([
                        Select::make('roleID')
                            ->label('Role')
                            ->relationship('role', 'role_name')
                            ->required()
                            ->preload()
                            ->native(false),
                        Select::make('status')
                            ->label('Status Approval')
                            ->options([
                                MasterUser::STATUS_PENDING => 'Pending',
                                MasterUser::STATUS_ACTIVE => 'Active',
                                MasterUser::STATUS_INACTIVE => 'Inactive',
                            ])
                            ->required()
                            ->default(MasterUser::STATUS_PENDING)
                            ->native(false),
                        Select::make('flagInitialChangePassword')
                            ->label('Wajib Ganti Password Awal')
                            ->options([
                                'YES' => 'YES',
                                'NO' => 'NO',
                            ])
                            ->required()
                            ->default('YES')
                            ->native(false),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->rule(Password::default())
                            ->autocomplete('new-password')
                            ->helperText('Kosongkan saat edit jika tidak ingin mengubah password.'),
                    ]),
            ]);
    }
}
