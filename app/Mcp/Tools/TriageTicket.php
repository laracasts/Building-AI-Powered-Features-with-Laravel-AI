<?php

namespace App\Mcp\Tools;

use App\Ai\Agents\TicketTriager;
use App\Models\Ticket;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('A description of what this tool does.')]
class TriageTicket extends Tool
{

// public function description() {
//     return '';
// }
    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'integer', 'min:1']
        ]);

        $ticket = Ticket::findOrFail($data['ticket_id']);

        $response = TicketTriager::make()->prompt(
        "Subject: {$ticket->subject}\n\n{$ticket->messages()->latest()->first()?->body}"
        );

        return Response::structured([
            'priority' => $response['priority'],
            'department' => $response['department'],
            'sentiment' => $response['sentiment'],
            'tags' => $response['tags'],
            'summary' => $response['summary'] ?? null,
        ])->responses()->first();
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\Contracts\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'ticket_id' => $schema->integer()->min(1)
        ];
    }
}
