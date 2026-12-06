<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Model must define $queryFilters: column => 'exact' | 'like' | 'range'
 */
trait HasQueryFilters
{
    /**
     * @param Builder $query
     * @param array $params
     * @return Builder
     */
    public function scopeFilter(Builder $query, array $params): Builder
    {
        foreach ($this->queryFilters as $column => $type) {
            $value = $params[$column] ?? null;
            if ($value === null || $value === '') {
                continue;
            }

            if ($type === 'range') {
                if (!is_array($value)) {
                    continue;
                }
                if (isset($value['gte']) && $value['gte'] !== '') {
                    $query->where($column, '>=', $value['gte']);
                }
                if (isset($value['lte']) && $value['lte'] !== '') {
                    $query->where($column, '<=', $value['lte']);
                }
                continue;
            }

            if (is_array($value)) {
                continue;
            }

            if ($type === 'like') {
                $query->where($column, 'like', '%' . $value . '%');
            } else {
                $query->where($column, $value);
            }
        }

        return $query;
    }

    /**
     * @param Builder $query
     * @param array $params
     * @return Builder
     */
    public function scopePaginateByQuery(Builder $query, array $params): Builder
    {
        $page = max(1, (int) ($params['page'] ?? 1));
        $itemsPerPage = max(1, (int) ($params['itemsPerPage'] ?? 10));

        return $query
            ->orderBy('id')
            ->skip(($page - 1) * $itemsPerPage)
            ->take($itemsPerPage);
    }
}
