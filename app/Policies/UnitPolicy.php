<?php

namespace App\Policies;

class UnitPolicy extends BaseResourcePolicy
{
    public function __construct()
    {
        parent::__construct('UnitResource');
    }
}
