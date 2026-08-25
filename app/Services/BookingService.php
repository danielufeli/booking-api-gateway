<?php

namespace App\Services;

use App\Datasource\NetworkHandler;

class BookingService
{
    protected NetworkHandler $network;

    public function __construct()
    {
        $this->network = new NetworkHandler(
            env('BOOKING_SERVICE_URL')
        );
    }

    /**
     * Create a booking through booking-service.
     */
    public function create(array $data)
    {
        return $this->network->post('/bookings', $data)['data'];
    }

    /**
     * Update a booking through booking-service.
     */
    public function update(int $id, array $data)
    {
        return $this->network->put(
            "/bookings/{$id}",
            $data
        )['data'];
    }

    /**
     * Cancel a booking through booking-service.
     */
    public function cancel(int $id)
    {
        return $this->network->patch(
            "/bookings/{$id}/cancel"
        )['data'];
    }

    /**
     * Check available resources through booking-service.
     */
    public function checkAvailability(
        ?string $type,
        string $from,
        string $to
    ) {
        $query = [
            'from' => $from,
            'to' => $to,
        ];

        if ($type !== null) {
            $query['type'] = $type;
        }

        return $this->network->get(
            '/availability',
            $query
        )['data'];
    }
}