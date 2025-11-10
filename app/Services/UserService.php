<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function store($data)
    {

        User::create($data);
    }

    public function update($user, $data)
    {
        if (empty($data['password']))
            unset($data['password']);

        $user->update($data);
    }
}
