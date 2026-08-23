<?php

namespace App\GraphQL\Queries;

use App\Models\Booking;
use App\Models\Resource;
use Carbon\Carbon;

/**
 * CheckAvailability is a read, but not one @all/@find/@whereConditions
 * can express — it needs to check a resource's own availability window
 * (open_time/close_time, blocked) together with overlapping confirmed
 * bookings, in one combined answer. Still no REST call: both Resource
 * and Booking are queried directly over the "booking" connection, same
 * as ListBookings/GetBooking.
 */
class BookingQuery
{
    public function checkAvailability($_, array $args): bool
    {
        $resource = Resource::find($args['resource_id']);

        if (! $resource) {
            return false;
        }

        if ($resource->blocked) {
            return false;
        }

        $start = Carbon::parse($args['start_time']);
        $end = Carbon::parse($args['end_time']);

        if ($resource->open_time && $resource->close_time) {
            $openTime = Carbon::parse($resource->open_time)->format('H:i');
            $closeTime = Carbon::parse($resource->close_time)->format('H:i');

            if ($start->format('H:i') < $openTime || $end->format('H:i') > $closeTime) {
                return false;
            }
        }

        $hasOverlap = Booking::where('resource_id', $resource->id)
            ->where('status', 'confirmed')
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();

        return ! $hasOverlap;
    }
}