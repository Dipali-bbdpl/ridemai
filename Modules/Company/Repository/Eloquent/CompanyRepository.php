<?php

namespace Modules\Company\Repository\Eloquent;

use App\Repository\Eloquent\BaseRepository;
use Modules\Company\Entities\Company;
use Modules\Company\Repository\CompanyRepositoryInterface;

class CompanyRepository extends BaseRepository implements CompanyRepositoryInterface
{
     public function __construct(Company $model)
    {
        $this->model = $model;
    }
}
