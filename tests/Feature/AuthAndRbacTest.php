<?php

namespace Tests\Feature;

use App\Filament\Pages\ForcePasswordChange;
use App\Models\MasterRole;
use App\Models\MasterUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_super_admin_can_access_admin_panel_and_manage_master_users(): void
    {
        $superAdminRole = MasterRole::factory()->superAdmin()->create();
        $salesRole = MasterRole::factory()->sales()->create();

        $superAdmin = MasterUser::factory()->active()->create([
            'roleID' => $superAdminRole->roleID,
            'firstName' => 'Super',
            'lastName' => 'Admin',
        ]);

        $otherUser = MasterUser::factory()->pending()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $this->assertSame('Super Admin', $superAdmin->getFilamentName());
        $this->assertTrue($superAdmin->can('viewAny', MasterUser::class));
        $this->assertTrue($superAdmin->can('create', MasterUser::class));
        $this->assertTrue($superAdmin->can('update', $otherUser));
        $this->assertTrue($superAdmin->can('delete', $otherUser));
        $this->assertFalse($superAdmin->can('delete', $superAdmin));

        $this->actingAs($superAdmin)
            ->get('/admin')
            ->assertOk();
    }

    public function test_active_sales_can_access_admin_panel_but_is_denied_master_user_management(): void
    {
        $salesRole = MasterRole::factory()->sales()->create();

        $salesUser = MasterUser::factory()->active()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $targetUser = MasterUser::factory()->pending()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $this->assertFalse($salesUser->can('viewAny', MasterUser::class));
        $this->assertFalse($salesUser->can('view', $targetUser));
        $this->assertFalse($salesUser->can('create', MasterUser::class));
        $this->assertFalse($salesUser->can('update', $targetUser));
        $this->assertFalse($salesUser->can('delete', $targetUser));

        $this->actingAs($salesUser)
            ->get('/admin')
            ->assertOk();
    }

    public function test_pending_and_inactive_users_are_blocked_from_admin_panel(): void
    {
        $salesRole = MasterRole::factory()->sales()->create();

        $pendingUser = MasterUser::factory()->pending()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $inactiveUser = MasterUser::factory()->inactive()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $this->actingAs($pendingUser)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($inactiveUser)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_user_with_initial_password_flag_is_redirected_and_can_update_password(): void
    {
        $salesRole = MasterRole::factory()->sales()->create();
        $oldChangeDate = now()->subDays(10);

        $user = MasterUser::factory()->active()->mustChangePassword()->create([
            'roleID' => $salesRole->roleID,
            'dateLastChangePassword' => $oldChangeDate,
        ]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect(ForcePasswordChange::getUrl());

        $this->actingAs($user)
            ->withHeaders([
                'X-Livewire' => 'true',
                'Referer' => ForcePasswordChange::getUrl(),
            ])
            ->get('/admin/car-models')
            ->assertRedirect(ForcePasswordChange::getUrl());

        Livewire::actingAs($user)
            ->test(ForcePasswordChange::class)
            ->fillForm([
                'password' => 'NewSecurePass123!',
                'passwordConfirmation' => 'NewSecurePass123!',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin');

        $user->refresh();

        $this->assertSame('NO', $user->flagInitialChangePassword);
        $this->assertTrue(Hash::check('NewSecurePass123!', $user->password));
        $this->assertTrue($user->dateLastChangePassword->gt($oldChangeDate));

        $this->flushSession();

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk();
    }
}
