<?php

namespace App\Policies;

use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class RolePolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
	}
	
	public function admin(User $user)
    {
        return ($user->role != 'peserta' ? Response::allow() : Response::deny('You are not authorized in this page !'));
	}
	
	public function peserta(User $user)
    {
        return ($user->role == 'peserta' ? Response::allow() : Response::deny('You are not authorized in this page !'));
    }
}
