<?php

namespace App\Models;

use Database\Factories\MasterRoleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterRole extends Model
{
    /** @use HasFactory<MasterRoleFactory> */
    use HasFactory;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_SALES = 'sales';

    protected $table = 'master_role';

    protected $primaryKey = 'roleID';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'role_name',
        'role_slug',
        'description',
    ];

    /**
     * @return HasMany<MasterUser, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(MasterUser::class, 'roleID', 'roleID');
    }
}
