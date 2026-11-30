<?php

namespace App\Models;

use Database\Factories\CarVariantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarVariant extends Model
{
    /** @use HasFactory<CarVariantFactory> */
    use HasFactory;

    protected $table = 'car_variants';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'car_model_id',
        'name',
        'price_otr',
        'transmission',
        'powertrain_detail',
        'power_output',
        'range_or_efficiency',
        'seat_capacity',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_otr' => 'integer',
            'seat_capacity' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<CarModel, $this>
     */
    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }
}
