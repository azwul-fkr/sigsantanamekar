<?php

namespace App\Enums;

enum OperationalStatus: string
{
    case OPEN = 'open';
    case LIMITED_ACCESS = 'limited_access';
    case MAINTENANCE = 'maintenance';
    case WEATHER_WARNING = 'weather_warning';
    case CLOSED = 'closed';
}
