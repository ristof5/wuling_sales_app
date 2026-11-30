<?php

namespace App\Models;

use Database\Factories\CarSpecificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarSpecification extends Model
{
    /** @use HasFactory<CarSpecificationFactory> */
    use HasFactory;

    public const GROUPS = [
        'Performa & Baterai/Mesin' => 'Performa & Baterai/Mesin',
        'Dimensi' => 'Dimensi',
        'Keselamatan' => 'Keselamatan',
        'Interior & Hiburan' => 'Interior & Hiburan',
    ];

    protected $table = 'car_specifications';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'car_model_id',
        'group_name',
        'spec_label',
        'spec_value',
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
}
