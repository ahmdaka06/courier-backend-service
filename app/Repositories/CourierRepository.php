<?php

namespace App\Repositories;

use App\DTOs\CourierData;
use App\Models\Courier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class CourierRepository
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $query = Courier::query()
            ->with('image');

        $this->applySearch($query, $filters['search'] ?? null);
        $this->applyLevelFilter($query, $filters['level'] ?? null);
        $this->applySorting($query, $filters);

        return $query->paginate(
            perPage: $filters['per_page'] ?? 15
        );
    }

    public function create(CourierData $data): Courier
    {
        return Courier::query()->create($data->toArray());
    }

    public function update(Courier $courier, CourierData $data): Courier
    {
        $courier->update($data->toArray());

        return $courier->refresh()->load('image');
    }

    public function delete(Courier $courier): bool
    {
        return $courier->delete();
    }

    private function applySearch(Builder $query, ?string $search): void
    {
        if (! $search) {
            return;
        }

        $keywords = preg_split('/\s+/', trim($search));

        $query->where(function (Builder $query) use ($keywords) {
            foreach ($keywords as $keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            }
        });
    }

    private function applyLevelFilter(Builder $query, ?string $levels): void
    {
        if (! $levels) {
            return;
        }

        $levelValues = collect(explode(',', $levels))
            ->map(fn (string $level) => (int) trim($level))
            ->filter(fn (int $level) => $level >= 1 && $level <= 5)
            ->unique()
            ->values()
            ->all();

        if (! empty($levelValues)) {
            $query->whereIn('level', $levelValues);
        }
    }

    private function applySorting(Builder $query, array $filters): void
    {
        $allowedSorts = [
            'name',
            'registered_at',
        ];

        $sort = $filters['sort'] ?? 'name';
        $direction = strtolower($filters['direction'] ?? 'asc');

        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'name';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        $query->orderBy($sort, $direction);
    }
}
