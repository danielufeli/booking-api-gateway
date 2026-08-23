<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use MichaelAChrisco\ReadOnly\ReadOnlyTrait;

/**
 * Reads booking-service's `bookings` table directly over the "booking"
 * connection, same as Resource. Read-only for the same reason: writes
 * go through booking-service's REST API via BookingService, not through
 * this model.
 *
 * @property int $id
 * @property string $uuid
 * @property int $resource_id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $start_time
 * @property \Illuminate\Support\Carbon $end_time
 * @property string $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Booking extends Model
{
    use ReadOnlyTrait;

    protected $connection = 'booking';
    protected $table = 'bookings';
}