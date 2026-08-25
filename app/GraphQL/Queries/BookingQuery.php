<?php

namespace App\GraphQL\Queries;

use App\Services\BookingService;

final class BookingQuery
{
    public function checkAvailability($_, array $args): array
{
    $bookingService = new BookingService();

    return $bookingService->checkAvailability(
        $args['type'] ?? null,
        $args['start_time'],
        $args['end_time']
    );
}
}