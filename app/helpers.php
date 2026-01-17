<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('has_group_access')) {
    function has_group_access(array $groups)
    {
        $user = Auth::user();
        if (!$user) return false;

        return true;

        foreach ($groups as $group) {
            if ($user->hasGroup($group)) { // or your logic to check user group
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('has_access')) {
    function has_access(string $route)
    {
        $user = Auth::user();
        if (!$user) return false;

        return true;
    }
}
