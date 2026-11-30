<?php

namespace App\Models;

use Database\Factories\CarImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarImage extends Model
{
    /** @use HasFactory<CarImageFactory> */
    use HasFactory;

    public const TYPES = [
        'exterior' => 'Exterior',
        'interior' => 'Interior',
        'feature' => 'Feature',
    ];

    protected $table = 'car_images';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'car_model_id',
        'car_color_id',
        'image_path',
        'image_type',
        'caption',
        'is_primary',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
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
     * @return BelongsTo<CarColor, $this>
     */
    public function color(): BelongsTo
    {
        return $this->belongsTo(CarColor::class, 'car_color_id');
    }
}
