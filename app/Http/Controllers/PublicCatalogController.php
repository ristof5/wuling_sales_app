<?php

namespace App\Http\Controllers;

use App\Models\CarColor;
use App\Models\CarImage;
use App\Models\CarModel;
use App\Models\CarVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));
        $searchQuery = trim((string) $request->query('q', ''));

        if ($selectedCategory !== '' && ! array_key_exists($selectedCategory, CarModel::CATEGORIES)) {
            $selectedCategory = '';
        }

        $basePublishedQuery = CarModel::query()
            ->where('is_published', true);

        $cars = (clone $basePublishedQuery)
            ->with([
                'primaryImage',
                'variants' => fn ($query) => $query->where('is_active', true),
                'colors',
            ])
            ->when($selectedCategory !== '', fn (Builder $query) => $query->where('category', $selectedCategory))
            ->when($searchQuery !== '', function (Builder $query) use ($searchQuery): void {
                $query->where(function (Builder $subQuery) use ($searchQuery): void {
                    $subQuery
                        ->whereLike('name', "%{$searchQuery}%", caseSensitive: false)
                        ->orWhereLike('tagline', "%{$searchQuery}%", caseSensitive: false);
                });
            })
            ->orderBy('id')
            ->get();

        $featuredCar = (clone $basePublishedQuery)
            ->with(['primaryImage'])
            ->orderByRaw("CASE WHEN category = 'EV' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->first();

        $hasCommercial = (clone $basePublishedQuery)
            ->where('category', 'Commercial')
            ->exists();

        $categories = [
            '' => 'Semua',
            'EV' => 'EV',
            'Hybrid' => 'Hybrid',
            'SUV' => 'SUV',
            'MPV' => 'MPV',
        ];

        if ($hasCommercial) {
            $categories['Commercial'] = 'Commercial';
        }

        return view('catalog.index', [
            'cars' => $cars,
            'featuredCar' => $featuredCar,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function show(CarModel $carModel): View
    {
        abort_unless($carModel->is_published, 404);

        $carModel->load([
            'variants' => fn ($query) => $query->where('is_active', true),
            'specifications',
            'colors',
            'images.color',
        ]);

        $variantsPayload = $carModel->variants->map(fn (CarVariant $variant): array => [
            'id' => $variant->id,
            'name' => $variant->name,
            'price_otr' => $variant->price_otr,
            'transmission' => $variant->transmission ?? '-',
            'powertrain_detail' => $variant->powertrain_detail ?? '-',
            'power_output' => $variant->power_output ?? '-',
            'range_or_efficiency' => $variant->range_or_efficiency ?? '-',
            'seat_capacity' => $variant->seat_capacity ? "{$variant->seat_capacity} Kursi" : '-',
        ])->values()->all();

        $imagesPayload = $carModel->images->map(fn (CarImage $image): array => [
            'id' => $image->id,
            'url' => Storage::disk('public')->url($image->image_path),
            'color_id' => $image->car_color_id,
            'color_name' => $image->color?->color_name,
            'type' => $image->image_type,
            'caption' => $image->caption ?: $carModel->name,
            'is_primary' => $image->is_primary,
        ])->values()->all();

        $colorsPayload = $carModel->colors->map(fn (CarColor $color): array => [
            'id' => $color->id,
            'name' => $color->color_name,
            'hex' => $color->hex_code,
        ])->values()->all();

        $groupedSpecifications = $carModel->specifications->groupBy('group_name');

        return view('catalog.show', [
            'car' => $carModel,
            'variantsPayload' => $variantsPayload,
            'imagesPayload' => $imagesPayload,
            'colorsPayload' => $colorsPayload,
            'groupedSpecifications' => $groupedSpecifications,
        ]);
    }
}
