<?php

namespace Tests\Feature;

use App\Models\CarColor;
use App\Models\CarModel;
use App\Models\CarSpecification;
use App\Models\CarVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_published_models_on_home_catalog_while_drafts_are_hidden(): void
    {
        $published = CarModel::factory()->create([
            'name' => 'Wuling Air ev',
            'slug' => 'wuling-air-ev',
            'category' => 'EV',
            'starting_price' => 190000000,
            'is_published' => true,
        ]);

        CarVariant::factory()->create([
            'car_model_id' => $published->id,
            'name' => 'Lite 200 km',
            'price_otr' => 190000000,
            'range_or_efficiency' => '200 km',
            'seat_capacity' => 4,
            'is_active' => true,
        ]);

        CarColor::factory()->create([
            'car_model_id' => $published->id,
            'color_name' => 'Pristine White',
            'hex_code' => '#F8FAFC',
        ]);

        CarModel::factory()->draft()->create([
            'name' => 'Wuling Secret Prototype',
            'slug' => 'wuling-secret-prototype',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('favicon.svg')
            ->assertSee('Wuling Air ev')
            ->assertSee('Rp 190.000.000')
            ->assertSee('200 km')
            ->assertSee('4 Kursi')
            ->assertDontSee('Wuling Secret Prototype');
    }

    public function test_public_catalog_supports_category_filter_and_search(): void
    {
        CarModel::factory()->create([
            'name' => 'Wuling BinguoEV',
            'slug' => 'wuling-binguo-ev',
            'category' => 'EV',
            'is_published' => true,
        ]);

        CarModel::factory()->create([
            'name' => 'Wuling Alvez',
            'slug' => 'wuling-alvez',
            'category' => 'SUV',
            'is_published' => true,
        ]);

        $this->get('/?category=EV')
            ->assertOk()
            ->assertSee('Wuling BinguoEV')
            ->assertDontSee('Wuling Alvez');

        $this->get('/?q=alvez')
            ->assertOk()
            ->assertSee('Wuling Alvez')
            ->assertDontSee('Wuling BinguoEV');
    }

    public function test_guest_can_view_published_car_detail_with_active_variants_specs_and_colors(): void
    {
        $car = CarModel::factory()->create([
            'name' => 'Wuling Cloud EV',
            'slug' => 'wuling-cloud-ev',
            'category' => 'EV',
            'starting_price' => 398000000,
            'is_published' => true,
        ]);

        CarVariant::factory()->create([
            'car_model_id' => $car->id,
            'name' => 'Pro 460 km',
            'price_otr' => 398000000,
            'is_active' => true,
        ]);

        CarVariant::factory()->create([
            'car_model_id' => $car->id,
            'name' => 'Hidden Discontinued Variant',
            'price_otr' => 350000000,
            'is_active' => false,
        ]);

        CarSpecification::factory()->create([
            'car_model_id' => $car->id,
            'group_name' => 'Performa & Baterai/Mesin',
            'spec_label' => 'Baterai',
            'spec_value' => '50.6 kWh LFP',
        ]);

        CarColor::factory()->create([
            'car_model_id' => $car->id,
            'color_name' => 'Cloud White',
            'hex_code' => '#F1F5F9',
        ]);

        $this->get('/mobil/wuling-cloud-ev')
            ->assertOk()
            ->assertSee('favicon.svg')
            ->assertSee('Wuling Cloud EV')
            ->assertSee('Pro 460 km')
            ->assertSee('Rp 398.000.000')
            ->assertSee('50.6 kWh LFP')
            ->assertSee('Cloud White')
            ->assertSee('Simulasi Kredit')
            ->assertSee('https://wa.me/6282129618748')
            ->assertSee('Tanya Sales')
            ->assertDontSee('Hidden Discontinued Variant');
    }

    public function test_unpublished_car_detail_returns_404(): void
    {
        CarModel::factory()->draft()->create([
            'slug' => 'draft-model',
        ]);

        $this->get('/mobil/draft-model')
            ->assertNotFound();
    }

    public function test_health_check_endpoint_returns_ok_for_cloud_probes(): void
    {
        $this->get('/up')
            ->assertOk();
    }

    public function test_public_pages_render_floating_whatsapp_bubble_chat_without_overlapping_detail_sticky_bar(): void
    {
        $car = CarModel::factory()->create([
            'name' => 'Wuling Alvez',
            'slug' => 'wuling-alvez',
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('wa-bubble-toggle')
            ->assertSee('bottom-5 md:bottom-6')
            ->assertSee('Chat Sales')
            ->assertSee('Mulai Chat WhatsApp');

        $this->get("/mobil/{$car->slug}")
            ->assertOk()
            ->assertSee('wa-bubble-toggle')
            ->assertSee('bottom-20 md:bottom-6')
            ->assertSee('Jadwalkan Test Drive');
    }
}
