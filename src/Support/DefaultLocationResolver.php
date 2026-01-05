<?php

namespace KalynaSolutions\Tus\Support;

use KalynaSolutions\Tus\Contracts\LocationResolver;

class DefaultLocationResolver implements LocationResolver
{
    public function resolve(string $id): string
    {
        // If a full URL is configured, prepend it and build a relative route path without domain
        if (config('tus.url')) {
            return rtrim((string) config('tus.url'), '/').route(config('tus.route_name', 'tus.patch'), $id, false);
        }

        // Otherwise let Laravel generate an absolute URL for the route
        return route(config('tus.route_name', 'tus.patch'), $id);
    }
}
