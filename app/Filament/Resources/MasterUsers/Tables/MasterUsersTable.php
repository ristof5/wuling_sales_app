<?php

namespace App\Filament\Resources\MasterUsers\Tables;

use App\Models\MasterUser;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MasterUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('requestDate', 'desc')
            ->columns([
                TextColumn::make('r_userID')
                    ->label('ID Karyawan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Nama')
                    ->state(fn (MasterUser $record): string => $record->getFilamentName())
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function (Builder $subQuery) use ($search): void {
                            $subQuery
                                ->whereLike('firstName', "%{$search}%", caseSensitive: false)
                                ->orWhereLike('lastName', "%{$search}%", caseSensitive: false);
                        });
                    }),
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role.role_name')
                    ->label('Role')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'Super Admin' ? 'danger' : 'info')
                    ->sortable(),
                TextColumn::make('site')
                    ->label('Cabang')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        MasterUser::STATUS_ACTIVE => 'success',
                        MasterUser::STATUS_PENDING => 'warning',
                        default => 'danger',
                    })
                    ->sortable(),
                TextColumn::make('flagInitialChangePassword')
                    ->label('Ganti PW Awal')
                    ->badge()
                    ->color(fn (?string $state): string => strtoupper((string) $state) === 'YES' ? 'warning' : 'gray')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('approveDate')
                    ->label('Disetujui')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        MasterUser::STATUS_PENDING => 'Pending',
                        MasterUser::STATUS_ACTIVE => 'Active',
                        MasterUser::STATUS_INACTIVE => 'Inactive',
                    ]),
                SelectFilter::make('roleID')
                    ->label('Role')
                    ->relationship('role', 'role_name'),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(function (MasterUser $record): bool {
                        $actor = Filament::auth()->user();

                        return $record->status !== MasterUser::STATUS_ACTIVE
                            && $actor instanceof MasterUser
                            && $actor->can('update', $record);
                    })
                    ->action(function (MasterUser $record): void {
                        $actor = Filament::auth()->user();
                        $actorIdentifier = $actor instanceof MasterUser ? $actor->r_userID : 'system';

                        $record->forceFill([
                            'status' => MasterUser::STATUS_ACTIVE,
                            'approveDate' => $record->approveDate ?? now(),
                            'modifyDate' => now(),
                            'modifyBy' => $actorIdentifier,
                        ])->save();

                        Notification::make()
                            ->title("Akun {$record->getFilamentName()} disetujui")
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
