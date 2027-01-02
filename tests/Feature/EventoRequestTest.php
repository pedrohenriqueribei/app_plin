<?php

namespace Tests\Feature;

use App\Http\Requests\EventoRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class EventoRequestTest extends TestCase
{
    public function test_event_can_end_earlier_on_a_later_date(): void
    {
        $this->assertEventTimeIsValid('2027-01-01', '2027-01-02', '10:00', '09:00');
    }

    public function test_event_must_end_later_when_it_starts_and_ends_on_the_same_date(): void
    {
        $this->assertEventTimeIsInvalid('2027-01-01', '2027-01-01', '10:00', '09:00');
    }

    private function assertEventTimeIsValid(
        string $startDate,
        string $endDate,
        string $startTime,
        string $endTime,
    ): void {
        $this->assertTrue($this->eventTimePassesValidation($startDate, $endDate, $startTime, $endTime));
    }

    private function assertEventTimeIsInvalid(
        string $startDate,
        string $endDate,
        string $startTime,
        string $endTime,
    ): void {
        $this->assertFalse($this->eventTimePassesValidation($startDate, $endDate, $startTime, $endTime));
    }

    private function eventTimePassesValidation(
        string $startDate,
        string $endDate,
        string $startTime,
        string $endTime,
    ): bool {
        $request = EventoRequest::create('/', 'POST', [
            'dt_inicio' => $startDate,
            'dt_fim' => $endDate,
        ]);
        $rules = $request->rules();

        return Validator::make([
            'hr_inicio' => $startTime,
            'hr_fim' => $endTime,
        ], [
            'hr_inicio' => $rules['hr_inicio'],
            'hr_fim' => $rules['hr_fim'],
        ])->passes();
    }
}
