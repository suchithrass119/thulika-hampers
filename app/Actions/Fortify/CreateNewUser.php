<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * Public registration is disabled. Administrator accounts are created only
     * by the local interactive command.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        throw new NotFoundHttpException;
    }
}
