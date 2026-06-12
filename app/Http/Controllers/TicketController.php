<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Entidade;
use App\Models\Inbox;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\TicketAttachment;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Mail\TicketCreatedMail;
use App\Mail\TicketReplyMail;
use Illuminate\Support\Facades\Mail;

class TicketController extends Controller
{
    public function create(Request $request)
    {
        $user = auth()->user();

        return Inertia::render('Tickets/Create', [
            'inboxes' => Inbox::where('active', true)->get(),
            'statuses' => TicketStatus::orderBy('name')->get(),
            'types' => TicketType::orderBy('name')->get(),
            'entidades' => $user->role === 'client'
                ? Entidade::where('id', $user->entidade_id)->get(['id', 'nome'])
                : Entidade::orderBy('nome')->get(['id', 'nome']),
            'contactos' => Contacto::orderBy('nome')->get(['id', 'nome', 'email']),
            'selectedInboxId' => $request->query('inbox_id'),
            'authUser' => $user,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inbox_id' => 'required|exists:inboxes,id',
            'ticket_status_id' => 'required|exists:ticket_statuses,id',
            'ticket_type_id' => 'nullable|exists:ticket_types,id',
            'operator_id' => 'nullable|exists:users,id',
            'entidade_id' => 'nullable|exists:entidades,id',
            'contacto_id' => 'nullable|exists:contactos,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'cc_emails' => 'nullable|string',
        ]);

        if (auth()->user()->role === 'client') {
            $validated['entidade_id'] = auth()->user()->entidade_id;
            $validated['operator_id'] = null;
        }

        $ticket = Ticket::create([
            'number' => $this->generateNumber(),
            'subject' => $validated['subject'],
            'inbox_id' => $validated['inbox_id'],
            'ticket_status_id' => $validated['ticket_status_id'],
            'ticket_type_id' => $validated['ticket_type_id'] ?? null,
            'operator_id' => $validated['operator_id'] ?? Auth::id(),
            'entidade_id' => $validated['entidade_id'] ?? null,
            'contacto_id' => $validated['contacto_id'] ?? null,
            'cc_emails' => $this->parseCc($validated['cc_emails'] ?? null),
        ]);

        $ticket->messages()->create([
            'user_id' => Auth::id(),
            'sender_type' => 'operator',
            'body' => $validated['body'],
        ]);

        $ticket->logs()->create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'description' => 'Ticket criado.',
        ]);

        $ticket->load(['inbox', 'status', 'contacto', 'operator']);

        $emails = collect();

        if ($ticket->contacto?->email) {
            $emails->push($ticket->contacto->email);
        }

        if ($ticket->operator?->email) {
            $emails->push($ticket->operator->email);
        }

        foreach ($ticket->cc_emails ?? [] as $email) {
            $emails->push($email);
        }

        $emails = $emails->filter()->unique();

        foreach ($emails as $email) {
            Mail::to($email)->send(new TicketCreatedMail($ticket));
        }

        return redirect()->route('tickets.show', $ticket);
    }

    public function show(Ticket $ticket)
    {
        $user = auth()->user();

        if ($user->role === 'client' && $ticket->entidade_id !== $user->entidade_id) {
            abort(403);
        }

        $ticket->load([
            'inbox',
            'status',
            'type',
            'operator',
            'entidade',
            'contacto',
            'messages.user',
            'messages.contacto',
            'messages.attachments',
            'logs.user',
        ]);

        return Inertia::render('Tickets/Show', [
            'ticket' => $ticket,
            'statuses' => TicketStatus::orderBy('name')->get(),
            'operators' => User::orderBy('name')->get(['id', 'name']),
            'inboxes' => Inbox::where('active', true)->get(),
        ]);
    }

    private function generateNumber(): string
    {
        $next = (Ticket::max('id') ?? 0) + 1;

        return 'TC-' . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    private function parseCc(?string $emails): array
    {
        if (! $emails) {
            return [];
        }

        return collect(explode(',', $emails))
            ->map(fn ($email) => trim($email))
            ->filter()
            ->values()
            ->toArray();
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'body' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240',
        ]);

        $user = auth()->user();

        if ($user->role === 'client' && $ticket->entidade_id !== $user->entidade_id) {
            abort(403);
        }

        $message = $ticket->messages()->create([
            'user_id' => $user->id,
            'sender_type' => $user->role === 'client' ? 'client' : 'operator',
            'body' => $validated['body'],
        ]);

        $ticket->load(['inbox', 'status', 'contacto', 'operator']);

        $emails = collect();

        if ($ticket->contacto?->email) {
            $emails->push($ticket->contacto->email);
        }

        if ($ticket->operator?->email) {
            $emails->push($ticket->operator->email);
        }

        foreach ($ticket->cc_emails ?? [] as $email) {
            $emails->push($email);
        }

        $emails = $emails->filter()->unique();

        foreach ($emails as $email) {
            Mail::to($email)->send(new TicketReplyMail($ticket, $message));
        }

        if ($request->hasFile('attachments')) {

            foreach ($request->file('attachments') as $file) {

                $path = $file->store('ticket-attachments');

                $message->attachments()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        $ticket->logs()->create([
            'user_id' => Auth::id(),
            'action' => 'replied',
            'description' => 'Foi adicionada uma resposta ao ticket.',
        ]);

        return redirect()->back();
    }

    public function downloadAttachment(TicketAttachment $attachment)
    {
        return Storage::download($attachment->file_path, $attachment->original_name);
    }

    public function clientIndex()
    {
        $user = auth()->user();

        abort_if($user->role !== 'client', 403);

        return Inertia::render('Client/Tickets', [
            'tickets' => Ticket::with(['status', 'type', 'inbox', 'contacto'])
                ->where('entidade_id', $user->entidade_id)
                ->latest()
                ->get(),
        ]);
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (auth()->user()->role === 'client') {
            abort(403);
        }

        $validated = $request->validate([
            'ticket_status_id' => 'required|exists:ticket_statuses,id',
            'operator_id' => 'nullable|exists:users,id',
            'inbox_id' => 'required|exists:inboxes,id',
        ]);

        $oldStatus = $ticket->ticket_status_id;
        $oldOperator = $ticket->operator_id;
        $oldInbox = $ticket->inbox_id;

        $ticket->update($validated);

        if ($oldStatus != $ticket->ticket_status_id) {
            $ticket->logs()->create([
                'user_id' => Auth::id(),
                'action' => 'status_changed',
                'description' => 'Estado do ticket alterado.',
            ]);
        }

        if ($oldOperator != $ticket->operator_id) {
            $ticket->logs()->create([
                'user_id' => Auth::id(),
                'action' => 'operator_changed',
                'description' => 'Operador associado alterado.',
            ]);
        }

        if ($oldInbox != $ticket->inbox_id) {
            $ticket->logs()->create([
                'user_id' => Auth::id(),
                'action' => 'inbox_changed',
                'description' => 'Inbox do ticket alterada.',
            ]);
        }

        return redirect()->back();
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Ticket::with(['inbox', 'status', 'type', 'operator', 'entidade', 'contacto']);

        if ($user->role === 'client') {
            $query->where('entidade_id', $user->entidade_id);
        }

        $query
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('number', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhereHas('contacto', fn ($c) =>
                            $c->where('email', 'like', "%{$search}%")
                            ->orWhere('nome', 'like', "%{$search}%")
                        )
                        ->orWhereHas('entidade', fn ($e) =>
                            $e->where('nome', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                        );
                });
            })
            ->when($request->status_id, fn ($q, $id) => $q->where('ticket_status_id', $id))
            ->when($request->type_id, fn ($q, $id) => $q->where('ticket_type_id', $id))
            ->when($request->operator_id, fn ($q, $id) => $q->where('operator_id', $id))
            ->when($request->inbox_id, fn ($q, $id) => $q->where('inbox_id', $id));

        return Inertia::render('Tickets/Index', [
            'tickets' => $query->latest()->get(),
            'filters' => $request->only(['search', 'status_id', 'type_id', 'operator_id', 'inbox_id']),
            'statuses' => TicketStatus::orderBy('name')->get(),
            'types' => TicketType::orderBy('name')->get(),
            'operators' => User::orderBy('name')->get(['id', 'name']),
            'inboxes' => Inbox::where('active', true)->get(),
        ]);
    }
}
