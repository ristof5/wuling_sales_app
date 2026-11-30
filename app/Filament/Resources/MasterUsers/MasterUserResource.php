<?php

namespace App\Filament\Resources\MasterUsers;

use App\Filament\Resources\MasterUsers\Pages\CreateMasterUser;
use App\Filament\Resources\MasterUsers\Pages\EditMasterUser;
use App\Filament\Resources\MasterUsers\Pages\ListMasterUsers;
use App\Filament\Resources\MasterUsers\Schemas\MasterUserForm;
use App\Filament\Resources\MasterUsers\Tables\MasterUsersTable;
use App\Models\MasterUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MasterUserResource extends Resource
{
    protected static ?string $model = MasterUser::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Administrasi';

    protected static ?string $navigationLabel = 'Master User';

    protected static ?string $modelLabel = 'User';

    protected static ?string $pluralModelLabel = 'Master User';

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Schema $schema): Schema
    {
        return MasterUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MasterUsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMasterUsers::route('/'),
            'create' => CreateMasterUser::route('/create'),
            'edit' => EditMasterUser::route('/{record}/edit'),
        ];
    }
}
