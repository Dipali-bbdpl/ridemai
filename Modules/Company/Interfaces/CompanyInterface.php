<?php
namespace Modules\Company\Interfaces;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface CompanyInterface extends BaseRepositoryInterface
{
    public function trashed(array $attributes);

    public function restore(string $id);
    public function permanentDelete(string $id);
}