<?php

namespace App\Policies;

use App\Models\ArAsset;
use App\Models\User;

class ArAssetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isDosen();
    }

    public function view(User $user, ArAsset $arAsset): bool
    {
        return $arAsset->visibility === 'shared' || $arAsset->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isDosen();
    }

    public function update(User $user, ArAsset $arAsset): bool
    {
        return $arAsset->user_id === $user->id;
    }

    public function delete(User $user, ArAsset $arAsset): bool
    {
        return $arAsset->user_id === $user->id;
    }
}
