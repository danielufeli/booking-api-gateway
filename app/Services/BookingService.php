<?php

namespace App\Services;

use App\Datasource\NetworkHandler;

/**
 * Booking has no read methods here — ListBookings/GetBooking query
 * App\Models\Booking directly. This class exists for the writes:
 * booking-service owns creation/update/cancellation validation and
 * business logic (availability checks, etc.), not the gateway.
 */
class BookingService
{
    protected NetworkHandler $network;

    public function __construct()
    {
        $this->network = new NetworkHandler(env('BOOKING_SERVICE_URL'));
    }

    public function create(array $data)
    {
        return $this->network->post('/bookings', $data)['data'];
    }

    public function update(int $id, array $data)
    {
        return $this->network->put("/bookings/{$id}", $data)['data'];
    }

    public function cancel(int $id)
    {
        return $this->network->patch("/bookings/{$id}/cancel")['data'];
    }
}