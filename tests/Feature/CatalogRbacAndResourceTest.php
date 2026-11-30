<?php

namespace Tests\Feature;

use App\Filament\Resources\CarModels\Pages\CreateCarModel;
use App\Filament\Resources\CarModels\Pages\EditCarModel;
use App\Filament\Resources\MasterUsers\Pages\ListMasterUsers;
use App\Models\CarColor;
use App\Models\CarImage;
use App\Models\CarModel;
use App\Models\MasterRole;
use App\Models\MasterUser;
use Database\Seeders\CarCatalogSeeder;
use Database\Seeders\MasterRoleSeeder;
use Database\Seeders\MasterUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CatalogRbacAndResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_access_master_users_and_car_models_while_sales_gets_403_on_master_users(): void
    {
        $superAdminRole = MasterRole::factory()->superAdmin()->create();
        $salesRole = MasterRole::factory()->sales()->create();

        $superAdmin = MasterUser::factory()->active()->create([
            'roleID' => $superAdminRole->roleID,
        ]);

        $salesUser = MasterUser::factory()->active()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $pendingUser = MasterUser::factory()->pending()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $this->actingAs($superAdmin)
            ->get('/admin/master-users')
            ->assertOk();

        $this->actingAs($superAdmin)
            ->get('/admin/master-users/create')
            ->assertOk();

        $this->actingAs($superAdmin)
            ->get('/admin/car-models')
            ->assertOk();

        $this->actingAs($salesUser)
            ->get('/admin/master-users')
            ->assertForbidden();

        $this->actingAs($salesUser)
            ->get('/admin/master-users/create')
            ->assertForbidden();

        $this->actingAs($salesUser)
            ->get("/admin/master-users/{$pendingUser->userID}/edit")
            ->assertForbidden();

        $this->actingAs($salesUser)
            ->get('/admin/car-models')
            ->assertOk();

        $this->actingAs($salesUser)
            ->get('/admin/car-models/create')
            ->assertOk();
    }

    public function test_super_admin_can_approve_pending_user_from_master_users_table(): void
    {
        $superAdminRole = MasterRole::factory()->superAdmin()->create();
        $salesRole = MasterRole::factory()->sales()->create();

        $superAdmin = MasterUser::factory()->active()->create([
            'r_userID' => 'WLG-ADM-999',
            'roleID' => $superAdminRole->roleID,
        ]);

        $pendingUser = MasterUser::factory()->pending()->create([
            'roleID' => $salesRole->roleID,
        ]);

        Livewire::actingAs($superAdmin)
            ->test(ListMasterUsers::class)
            ->callTableAction('approve', $pendingUser);

        $pendingUser->refresh();

        $this->assertSame(MasterUser::STATUS_ACTIVE, $pendingUser->status);
        $this->assertNotNull($pendingUser->approveDate);
        $this->assertSame('WLG-ADM-999', $pendingUser->modifyBy);
    }

    public function test_sales_user_can_create_and_edit_car_model_with_variants_specifications_and_colors(): void
    {
        $salesRole = MasterRole::factory()->sales()->create();

        $salesUser = MasterUser::factory()->active()->create([
            'roleID' => $salesRole->roleID,
        ]);

        Livewire::actingAs($salesUser)
            ->test(CreateCarModel::class)
            ->fillForm([
                'name' => 'Wuling Air ev',
                'slug' => 'wuling-air-ev',
                'category' => 'EV',
                'starting_price' => 190000000,
                'tagline' => 'Drive For A Green Life',
                'description' => 'Compact electric city car.',
                'is_published' => true,
                'variants' => [
                    [
                        'name' => 'Long Range',
                        'price_otr' => 275000000,
                        'transmission' => 'Single Reduction Gear',
                        'powertrain_detail' => '26.7 kWh LFP',
                        'power_output' => '30 kW',
                        'range_or_efficiency' => '300 km',
                        'seat_capacity' => 4,
                        'is_active' => true,
                    ],
                ],
                'specifications' => [
                    [
                        'group_name' => 'Performa & Baterai/Mesin',
                        'spec_label' => 'Baterai',
                        'spec_value' => '26.7 kWh Lithium Ferro-Phosphate',
                    ],
                ],
                'colors' => [
                    [
                        'color_name' => 'Pristine White',
                        'hex_code' => '#F8FAFC',
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $carModel = CarModel::query()->where('slug', 'wuling-air-ev')->firstOrFail();

        $this->assertSame($salesUser->userID, $carModel->created_by);
        $this->assertSame($salesUser->userID, $carModel->updated_by);
        $this->assertCount(1, $carModel->variants);
        $this->assertCount(1, $carModel->specifications);
        $this->assertCount(1, $carModel->colors);

        Livewire::actingAs($salesUser)
            ->test(EditCarModel::class, ['record' => $carModel->getRouteKey()])
            ->fillForm([
                'tagline' => 'Updated Compact EV Tagline',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $carModel->refresh();
        $this->assertSame('Updated Compact EV Tagline', $carModel->tagline);
    }

    public function test_deleting_car_color_nullifies_car_image_color_reference(): void
    {
        $carModel = CarModel::factory()->create();
        $color = CarColor::factory()->create(['car_model_id' => $carModel->id]);
        $image = CarImage::factory()->create([
            'car_model_id' => $carModel->id,
            'car_color_id' => $color->id,
            'is_primary' => true,
        ]);

        $color->delete();
        $image->refresh();

        $this->assertNull($image->car_color_id);
        $this->assertSame($image->id, $carModel->primaryImage?->id);
    }

    public function test_car_catalog_seeder_is_idempotent_and_leaves_images_empty(): void
    {
        $this->seed([
            MasterRoleSeeder::class,
            MasterUserSeeder::class,
            CarCatalogSeeder::class,
        ]);

        $this->seed(CarCatalogSeeder::class);

        $this->assertSame(6, CarModel::query()->count());
        $this->assertSame(0, CarImage::query()->count());

        $airEv = CarModel::query()->where('slug', 'wuling-air-ev')->firstOrFail();
        $this->assertSame(3, $airEv->variants()->count());
        $this->assertSame(6, $airEv->specifications()->count());
        $this->assertSame(5, $airEv->colors()->count());
    }

    public function test_sales_user_can_assign_existing_car_image_to_car_color_on_edit_page(): void
    {
        Storage::fake('public');

        $salesRole = MasterRole::factory()->sales()->create();
        $salesUser = MasterUser::factory()->active()->create([
            'roleID' => $salesRole->roleID,
        ]);

        $carModel = CarModel::factory()->create();
        $color = CarColor::factory()->create([
            'car_model_id' => $carModel->id,
            'color_name' => 'Pristine White',
            'hex_code' => '#F8FAFC',
        ]);

        $storedPath = UploadedFile::fake()->image('sample.jpg')->store('car-images', 'public');

        $image = CarImage::factory()->create([
            'car_model_id' => $carModel->id,
            'car_color_id' => null,
            'image_path' => $storedPath,
            'image_type' => 'exterior',
            'is_primary' => true,
        ]);

        Livewire::actingAs($salesUser)
            ->test(EditCarModel::class, ['record' => $carModel->getRouteKey()])
            ->assertOk()
            ->set("data.images.record-{$image->id}.car_color_id", $color->id)
            ->set("data.images.record-{$image->id}.caption", 'Tampak Depan')
            ->call('save')
            ->assertHasNoFormErrors();

        $image->refresh();

        $this->assertSame($color->id, $image->car_color_id);
        $this->assertSame('Tampak Depan', $image->caption);
        $this->assertSame('/storage/'.$storedPath, Storage::disk('public')->url($storedPath));
    }
}
