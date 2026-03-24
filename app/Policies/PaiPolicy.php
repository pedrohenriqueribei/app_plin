<?php

namespace App\Policies;

use App\Models\Pai;
use App\Models\User;

class PaiPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function view(Pai $authPai, Pai $pai)
    {
        return $authPai->id === $pai->id;
    }
}
