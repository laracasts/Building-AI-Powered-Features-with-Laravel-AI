<?php

use App\Ai\Agents\TicketTriager;
use App\Models\Ticket;
use Laravel\Ai\Responses\Data\Meta;
use Laravel\Ai\Responses\Data\Usage;
use Laravel\Ai\Responses\StructuredAgentResponse;

it('triager returns correct response', function () {
    TicketTriager::fake([
        new StructuredAgentResponse(
            invocationId: 'invocation_test',
            structured: [
                'priority' => 3,
                'department' => 'billing',
                'sentiment' => 'neutral',
                'tags' => ['refund'],
                'summary' => 'Customer asks about a refund',
            ],
            text: 'Structured output',
            usage: new Usage(10, 20, 30, 0),
            meta: new Meta('openai', 'gpt-test')
        )
    ])->preventStrayPrompts();

    $ticket = Ticket::factory()->create([
        'subject' => 'Refund request',
    ]);

    $response = TicketTriager::make()->prompt("Subject: {$ticket->subject}");

    expect($response['priority'])->toBe(3);
    expect($response['department'])->toBe('billing');
});
