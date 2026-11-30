<?php

namespace App\Models;

use Database\Factories\CarModelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CarModel extends Model
{
    /** @use HasFactory<CarModelFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'EV' => 'EV',
        'Hybrid' => 'Hybrid',
        'SUV' => 'SUV',
        'MPV' => 'MPV',
        'Commercial' => 'Commercial',
    ];

    protected $table = 'car_models';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'category',
        'tagline',
        'description',
        'starting_price',
        'is_published',
        'created_by',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starting_price' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return HasMany<CarVariant, $this>
     */
    public function variants(): HasMany
    {
        return $this->hasMany(CarVariant::class, 'car_model_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasMany<CarSpecification, $this>
     */
    public function specifications(): HasMany
    {
        return $this->hasMany(CarSpecification::class, 'car_model_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasMany<CarColor, $this>
     */
    public function colors(): HasMany
    {
        return $this->hasMany(CarColor::class, 'car_model_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasMany<CarImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class, 'car_model_id')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return HasOne<CarImage, $this>
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(CarImage::class, 'car_model_id')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return BelongsTo<MasterUser, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(MasterUser::class, 'created_by', 'userID');
    }

    /**
     * @return BelongsTo<MasterUser, $this>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(MasterUser::class, 'updated_by', 'userID');
    }

    public static function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public function powertrainBadgeClasses(): string
    {
        return match ($this->category) {
            'EV' => 'bg-[#E0F2FE] text-[#0369A1]',
            'Hybrid' => 'bg-[#D1FAE5] text-[#047857]',
            default => 'bg-[#F1F5F9] text-[#334155]',
        };
    }

    /**
     * @return list<string>
     */
    public function keyHighlights(): array
    {
        $firstVariant = $this->variants->first();

        if (! $firstVariant) {
            return [$this->category];
        }

        return array_values(array_filter([
            $firstVariant->range_or_efficiency,
            $firstVariant->seat_capacity ? "{$firstVariant->seat_capacity} Kursi" : null,
            $firstVariant->powertrain_detail ?: $firstVariant->transmission,
        ]));
    }
}
