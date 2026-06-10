<?php

namespace App\Policies;

class UfPolicy extends BaseResourcePolicy
{
    public function __construct()
    {
        parent::__construct('UfResource');
    }
}
