<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

trait CommonQueryScopes
{
    /**
     * Filter records by date range
     */
    public function scopeFilterByDate(Builder $query, ?string $startDate = null, ?string $endDate = null, string $column = 'created_at'): Builder
    {
        if ($startDate) {
            $query->whereDate($column, '>=', Carbon::parse($startDate));
        }

        if ($endDate) {
            $query->whereDate($column, '<=', Carbon::parse($endDate));
        }

        return $query;
    }

    /**
     * Search records by title or name field
     */
    public function scopeSearchByTitle(Builder $query, ?string $searchTerm, string $column = 'title'): Builder
    {
        if ($searchTerm) {
            return $query->where($column, 'like', "%{$searchTerm}%");
        }

        return $query;
    }
}
