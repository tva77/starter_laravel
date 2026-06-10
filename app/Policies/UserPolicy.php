<?php

namespace App\Policies;

class UserPolicy extends BaseResourcePolicy
{
    public function __construct()
    {
        parent::__construct('UserResource');
    }
}
