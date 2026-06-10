<?php

namespace App\Policies;

class CidadePolicy extends BaseResourcePolicy
{
    public function __construct()
    {
        parent::__construct('CidadeResource');
    }
}
