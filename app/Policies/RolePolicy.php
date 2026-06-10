<?php

namespace App\Policies;

class RolePolicy extends BaseResourcePolicy
{
    public function __construct()
    {
        parent::__construct('RoleResource');
    }
}
