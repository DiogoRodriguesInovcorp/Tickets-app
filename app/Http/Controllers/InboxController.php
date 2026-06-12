<?php

namespace App\Http\Controllers;

use App\Models\Inbox;
use Illuminate\Http\Request;
use App\Models\TicketStatus;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Entidade;
use Inertia\Inertia;

class InboxController extends Controller
{
    public function index()
    {
        return Inertia::render('Inboxes/Index', [
            'inboxes' => Inbox::withCount('tickets')
                ->where('active', true)
                ->get(),
        ]);
    }

    public function tickets(Request $request, Inbox $inbox)
    {
        $tickets = $inbox->tickets()
            ->with(['status', 'type', 'operator', 'entidade', 'contacto'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('number', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhereHas('contacto', function ($contacto) use ($search) {
                            $contacto->where('email', 'like', "%{$search}%")
                                ->orWhere('nome', 'like', "%{$search}%");
                        })
                        ->orWhereHas('entidade', function ($entidade) use ($search) {
                            $entidade->where('nome', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->status_id, fn ($q, $id) => $q->where('ticket_status_id', $id))
            ->when($request->type_id, fn ($q, $id) => $q->where('ticket_type_id', $id))
            ->when($request->operator_id, fn ($q, $id) => $q->where('operator_id', $id))
            ->when($request->entidade_id, fn ($q, $id) => $q->where('entidade_id', $id))
            ->latest()
            ->get();

        return Inertia::render('Inboxes/Tickets', [
            'inbox' => $inbox,
            'tickets' => $tickets,
            'filters' => $request->only([
                'search',
                'status_id',
                'type_id',
                'operator_id',
                'entidade_id',
            ]),
            'statuses' => TicketStatus::orderBy('name')->get(),
            'types' => TicketType::orderBy('name')->get(),
            'operators' => User::orderBy('name')->get(['id', 'name']),
            'entidades' => Entidade::orderBy('nome')->get(['id', 'nome']),
        ]);
    }
}
