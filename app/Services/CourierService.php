<?php

namespace App\Services;

use App\Models\Courier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CourierService
{
    /**
     * Get list of couriers with filtering, sorting and searching.
     */
    public function list(array $params): LengthAwarePaginator
    {
        $query = Courier::query();

        // Support search
        if (!empty($params['search'])) {
            $search = $params['search'];
            // Split by space or plus sign
            $keywords = preg_split('/[\s+]+/', $search, -1, PREG_SPLIT_NO_EMPTY);
            
            $query->where(function (Builder $q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->where('name', 'like', '%' . $keyword . '%');
                }
            });
        }

        // Support filter level
        if (!empty($params['level'])) {
            $levels = explode(',', $params['level']);
            $query->whereIn('level', $levels);
        }

        // Support sorting
        $sort = $params['sort'] ?? 'name';
        $direction = 'asc';

        if (str_starts_with($sort, '-')) {
            $direction = 'desc';
            $sort = ltrim($sort, '-');
        }

        // Only allow sorting by name or registered_at for now
        if (!in_array($sort, ['name', 'registered_at'])) {
            $sort = 'name';
        }

        $query->orderBy($sort, $direction);

        return $query->paginate($params['per_page'] ?? 15);
    }

    /**
     * Store a new courier.
     */
    public function store(array $data): Courier
    {
        return Courier::create($data);
    }

    /**
     * Update an existing courier.
     */
    public function update(Courier $courier, array $data): Courier
    {
        $courier->update($data);
        return $courier;
    }

    /**
     * Delete a courier.
     */
    public function delete(Courier $courier): bool
    {
        return $courier->delete();
    }
}
