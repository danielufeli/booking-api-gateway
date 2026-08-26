<?php

namespace App\GraphQL\Mutations;

use App\Exceptions\GraphQLException;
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
        try {
            $data = $this->bookingService->create([
                'resource_id' => $args['resource_id'],
                'start_time' => $args['start_time'],
                'end_time' => $args['end_time'],
            ]);

            $booking = Booking::find($data['id'] ?? null);

            if (! $booking) {
                throw new GraphQLException(
                    'Booking was created but could not be found.'
                );
            }

            return $booking;
        } catch (GraphQLException $e) {
            throw $e;
        }
    }

    public function update($_, array $args): Booking
    {
        try {
            $id = $args['id'];

            $data = array_filter([
                'resource_id' => $args['resource_id'] ?? null,
                'start_time' => $args['start_time'] ?? null,
                'end_time' => $args['end_time'] ?? null,
            ], fn ($value) => $value !== null);

            $response = $this->bookingService->update($id, $data);

            $booking = Booking::find($response['id'] ?? $id);

            if (! $booking) {
                throw new GraphQLException(
                    'Booking was updated but could not be found.'
                );
            }

            return $booking;
        } catch (GraphQLException $e) {
            throw $e;
        }
    }

    public function cancel($_, array $args): Booking
    {
        try {
            $id = $args['id'];

            $response = $this->bookingService->cancel($id);

            $booking = Booking::find($response['id'] ?? $id);

            if (! $booking) {
                throw new GraphQLException(
                    'Booking was cancelled but could not be found.'
                );
            }

            return $booking;
        } catch (GraphQLException $e) {
            throw $e;
        }
    }
}