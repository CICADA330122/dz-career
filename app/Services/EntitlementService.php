<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class EntitlementService
{
    public function has(User $user, string $feature): bool
    {
        if (! config('dzcareer.gating') || $user->is_admin) {
            return true;
        }

        return DB::table('entitlements')
            ->where('user_id', $user->id)
            ->where('feature_key', $feature)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->exists();
    }
}
