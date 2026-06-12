<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use App\Models\Ticket;
use App\Models\TicketStatus;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['inbox', 'status', 'operator', 'entidade'])
            ->latest()
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total' => $tickets->count(),
                'open' => $tickets->filter(fn ($t) => $t->status?->slug === 'aberto')->count(),
                'in_progress' => $tickets->filter(fn ($t) => $t->status?->slug === 'em-tratamento')->count(),
                'closed' => $tickets->filter(fn ($t) => $t->status?->slug === 'fechado')->count(),
            ],

            'inboxes' => Inbox::withCount('tickets')->get(),

            'statuses' => TicketStatus::withCount('tickets')->get(),

            'latestTickets' => $tickets->take(8)->values(),
        ]);
    }
}
