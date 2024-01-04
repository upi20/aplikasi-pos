<?php

use App\Models\User;

if (!function_exists('auth_has_role')) {
    function auth_has_role($param)
    {
        return auth()->user()->hasRole($param);
    }
}

if (!function_exists('auth_can')) {
    function auth_can(string $route)
    {
        return auth()->user()->can($route);
    }
}


if (!function_exists('is_admin')) {
    function is_admin()
    {
        if (auth()->user()) return auth_has_role(config('app.role_super_admin'));
        else return false;
    }
}

if (!function_exists('is_kurator')) {
    function is_kurator()
    {
        if (auth()->user()) return auth_has_role(config('app.role_kurator'));
        else return false;
    }
}

if (!function_exists('user')) {
    function user(): User|null
    {
        return auth()->user();
    }
}
