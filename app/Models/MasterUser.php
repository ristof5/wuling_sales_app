<?php

namespace App\Models;

use Database\Factories\MasterUserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class MasterUser extends Authenticatable implements FilamentUser, HasName
{
    /** @use HasFactory<MasterUserFactory> */
    use HasFactory, Notifiable;

    public const STATUS_PENDING = 'Pending';

    public const STATUS_ACTIVE = 'Active';

    public const STATUS_INACTIVE = 'Inactive';

    protected $table = 'master_user';

    protected $primaryKey = 'userID';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'r_userID',
        'email',
        'firstName',
        'lastName',
        'site',
        'departement',
        'position',
        'roleID',
        'status',
        'requestDate',
        'approveDate',
        'modifyDate',
        'modifyBy',
        'password',
        'flagInitialChangePassword',
        'dateLastChangePassword',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'requestDate' => 'datetime',
            'approveDate' => 'datetime',
            'modifyDate' => 'datetime',
            'dateLastChangePassword' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<MasterRole, $this>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(MasterRole::class, 'roleID', 'roleID');
    }

    public function getFilamentName(): string
    {
        $fullName = trim("{$this->firstName} {$this->lastName}");

        return $fullName !== '' ? $fullName : $this->email;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function requiresInitialPasswordChange(): bool
    {
        return strtoupper((string) $this->flagInitialChangePassword) === 'YES';
    }

    public function hasRole(string ...$roleSlugs): bool
    {
        $slug = $this->role?->role_slug;

        return $slug !== null && in_array($slug, $roleSlugs, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(MasterRole::ROLE_SUPER_ADMIN);
    }

    public function isSales(): bool
    {
        return $this->hasRole(MasterRole::ROLE_SALES);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isActive()
            && $this->hasRole(MasterRole::ROLE_SUPER_ADMIN, MasterRole::ROLE_SALES);
    }
}
