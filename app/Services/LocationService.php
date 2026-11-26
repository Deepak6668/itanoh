<?php

namespace App\Services;

use Stevebauman\Location\Location;

class LocationService
{
    public static function get($ipAddress)
    {
        $location = new Location();
        return $location->get($ipAddress);
    }
}
