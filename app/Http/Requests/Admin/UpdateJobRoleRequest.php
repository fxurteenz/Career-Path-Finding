<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

class UpdateJobRoleRequest extends StoreJobRoleRequest
{
    protected $errorBag = 'updateJobRole';
}
