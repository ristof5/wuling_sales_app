<?php

namespace App\Models;

use Database\Factories\CarColorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarColor extends Model
{
    /** @use HasFactory<CarColorFactory> */
    use HasFactory;

    protected $table = 'car_colors';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'car_model_id',
        'color_name',
        'hex_code',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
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

    /**
     * @return HasMany<CarImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class, 'car_color_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
