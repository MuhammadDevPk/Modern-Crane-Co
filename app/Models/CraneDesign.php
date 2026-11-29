<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property float $capacity_tonnes
 * @property float $span_meters
 * @property float $lifting_height_meters
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class CraneDesign extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'title',
        'capacity_tonnes',
        'span_meters',
        'lifting_height_meters',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capacity_tonnes' => 'float',
            'span_meters' => 'float',
            'lifting_height_meters' => 'float',
        ];
    }
}
