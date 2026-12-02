<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    public const LEVEL_MIN = 1;

    public const LEVEL_MAX = 5;

    public const VEHICLE_TYPES = ['motorcycle', 'car', 'van', 'bicycle'];

    public const STATUSES = ['active', 'inactive', 'suspended'];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'identity_number',
        'address',
        'vehicle_type',
        'vehicle_plate',
        'level',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
        ];
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (blank($search)) {
            return $query;
        }

        $terms = preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY);

        return $query->where(function (Builder $subQuery) use ($terms) {
            foreach ($terms as $term) {
                $subQuery->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($term).'%']);
            }
        });
    }

    public static function parseLevels(array|string|null $levels): array
    {
        if (blank($levels)) {
            return [];
        }

        $rawLevels = is_array($levels) ? $levels : explode(',', $levels);

        return array_values(array_map(
            'intval',
            array_filter(array_map('trim', $rawLevels), 'is_numeric')
        ));
    }

    public function scopeFilterByLevels(Builder $query, array|string|null $levels): Builder
    {
        if (blank($levels)) {
            return $query;
        }

        $parsedLevels = self::parseLevels($levels);

        if ($parsedLevels === []) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('level', $parsedLevels);
    }

    public function scopeSortByOption(Builder $query, ?string $sort, ?string $direction = null): Builder
    {
        $column = $sort === 'created_at' ? 'created_at' : 'name';
        $defaultDirection = $column === 'created_at' ? 'desc' : 'asc';
        $normalizedDirection = in_array(strtolower((string) $direction), ['asc', 'desc'], true)
            ? strtolower((string) $direction)
            : $defaultDirection;

        return $query->orderBy($column, $normalizedDirection)->orderBy('id', 'asc');
    }
}
