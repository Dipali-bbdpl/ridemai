<?php

namespace Modules\Company\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

use Modules\Company\Interfaces\CompanyInterface;
use Modules\UserManagement\Entities\User;

class CompanyRepository implements CompanyInterface
{
    private User $company;

    public function __construct(User $company)
    {
        $this->company = $company;
    }

    public function get(int $limit, int $offset, bool $dynamic_page = false, array $except = [], array $attributes = [], array $relations = []): LengthAwarePaginator|array|Collection
    {
        $query = $this->company->query();

        if (!empty($relations)) {
            $query->with($relations);
        }

        if (!empty($attributes['search'])) {
            $search = $attributes['search'];
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'LIKE', "%{$search}%")
                  ->orWhere('business_email', 'LIKE', "%{$search}%")
                  ->orWhere('business_phone', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($attributes['query']) && ($attributes['value'] ?? 'all') !== 'all') {
            $query->where($attributes['query'], $attributes['value']);
        }

        if (!empty($except)) {
            $query->whereNotIn('id', $except);
        }

        return !$dynamic_page
            ? $query->latest()->paginate($limit)->appends($attributes)
            : $query->latest()->paginate($limit, ['*'], 'page', $offset);
    }

    public function getBy(string $column, string|int $value, array $attributes = []): mixed
    {
        $query = $this->company->query();

        if (!empty($attributes)) {
            $query->with($attributes);
        }

        return $query->where($column, $value)->firstOrFail();
    }

  public function store(array $attributes): Model
{
    return $this->company->create($attributes);
}

public function update(array $attributes, string $id): Model
{
    $company = $this->getBy('id', $id);  // This might be returning null
    $company->update($attributes);      // So this throws error if $company is null
    return $company;
}



    public function destroy(string $id): Model
    {
        $company = $this->getBy('id', $id);
        $company->delete();
        return $company;
    }

    public function trashed(array $attributes)
    {
        $query = $this->company->onlyTrashed();

        if (!empty($attributes['search'])) {
            $search = $attributes['search'];
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'LIKE', "%{$search}%")
                  ->orWhere('business_email', 'LIKE', "%{$search}%")
                  ->orWhere('business_phone', 'LIKE', "%{$search}%");
            });
        }

        return $query->paginate(paginationLimit())->appends(['search' => $attributes['search'] ?? '']);
    }

    public function restore(string $id)
    {
        return $this->company->onlyTrashed()->findOrFail($id)->restore();
    }

    public function permanentDelete(string $id): Model
    {
        $company = $this->company->onlyTrashed()->findOrFail($id);
        $company->forceDelete();
        return $company;
    }
}
