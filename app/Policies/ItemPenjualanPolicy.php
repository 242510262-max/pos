<?php

namespace App\Policies;
use App\Models\Itempenjualan;
use App\Models\User;

class ItemPenjualanPolicy
{
    /**
     * Create a new policy instance.
     */
    public function delete(User $user, ItemPenjualan $itemPenjualan): bool
    {
        return $user->role === 'admin';
        
    }
}
