<?php

namespace App\GraphQL\Mutations;

use App\Models\Booking;
use App\Services\BookingService;

final class BookingMutator
{
    protected BookingService $bookingService;

    public function __construct()
    {
        $this->bookingService = new BookingService;
    }

    public function create($_, array $args): Booking
    {
        $data = $this->bookingService->create([
            'resource_id' => $args['resource_id'],
            'start_time' => $args['start_time'],
            'end_time' => $args['end_time'],
        ]);

        return Booking::find($data['id'] ?? null);
    }

    public function update($_, array $args): Booking
    {
        $id = $args['id'];
        unset($args['id']);

        $this->bookingService->update($id, $args);

        return Booking::find($id);
    }

    public function cancel($_, array $args): Booking
    {
        $this->bookingService->cancel($args['id']);

        return Booking::find($args['id']);
    }
}