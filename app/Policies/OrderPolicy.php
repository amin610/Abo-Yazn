<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'cashier'], true);
    }

    public function view(User $user, Order $order): bool
    {
        return in_array($user->role, ['admin', 'cashier'], true);
    }

    public function createInternal(User $user): bool
    {
        return in_array($user->role, ['admin', 'cashier'], true);
    }

    public function updateStatus(User $user, Order $order, string $newStatus): bool
    {
        if (! in_array($user->role, ['admin', 'cashier'], true)) {
            return false;
        }

        if ($user->role === 'admin') {
            return true;
        }

        $allowedCashierStatuses = [
            'pending',
            'confirmed',
            'preparing',
            'ready',
            'out_for_delivery',
            'delivered',
        ];

        return in_array($newStatus, $allowedCashierStatuses, true);
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'cashier' && ! in_array($order->status, ['delivered', 'cancelled'], true);
    }
}