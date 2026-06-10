<?php

namespace App\Policies;

class PermissionPolicy extends BaseResourcePolicy
{
    public function __construct()
    {
        parent::__construct('PermissionResource');
    }
}
