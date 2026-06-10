<?php

namespace App\Policies;

class SystemLogPolicy extends BaseResourcePolicy
{
    public function __construct()
    {
        parent::__construct('SystemLogResource');
    }
}
