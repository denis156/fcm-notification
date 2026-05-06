<?php

namespace Denis156\FcmNotification\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed execute(array $options = [])
 * @method static object|null getStatus()
 * @method static string|null getToken()
 *
 * @see \Denis156\FcmNotification\FcmNotification
 */
class FcmNotification extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Denis156\FcmNotification\FcmNotification::class;
    }
}
